<?php

namespace App\Controller;

use App\Entity\Reservation;
use App\Form\ReservationType;
use App\Repository\ReservationRepository;
use App\Repository\TripRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Dompdf\Dompdf;
use App\Entity\Trip;
#[Route('/reservation')]
final class ReservationController extends AbstractController
{
    #[Route(name: 'app_reservation_index', methods: ['GET'])]
public function index(ReservationRepository $reservationRepository, TripRepository $tripRepository): Response
{
    if ($this->isGranted('ROLE_ADMIN')) {
        // Group reservations by trip
        $trips = $tripRepository->findAll();
        $reservationsByTrip = [];
        foreach ($trips as $trip) {
            $reservations = $reservationRepository->findBy(['trip' => $trip]);
            if (count($reservations) > 0) {
                $reservationsByTrip[] = [
                    'trip' => $trip,
                    'reservations' => $reservations,
                ];
            }
        }
        return $this->render('reservation/index.html.twig', [
            'reservationsByTrip' => $reservationsByTrip,
        ]);
    }

    return $this->render('reservation/index.html.twig', [
        'reservations' => $reservationRepository->findBy(['user' => $this->getUser()]),
    ]);
}

    #[Route('/new', name: 'app_reservation_new', methods: ['GET', 'POST'])]
public function new(Request $request, EntityManagerInterface $entityManager, TripRepository $tripRepository, ReservationRepository $reservationRepository): Response
{
    $reservation = new Reservation();

    $tripId = $request->query->get('trip');
    if ($tripId) {
        $trip = $tripRepository->find($tripId);
        if ($trip) {
            // Check if user already booked this trip
            $existing = $reservationRepository->findUserReservationForTrip($trip, $this->getUser());
            if ($existing) {
                $this->addFlash('warning', 'You already have a reservation for this trip! Seat ' . $existing->getSeatNumber() . '.');
                return $this->redirectToRoute('app_trip_index');
            }
            $reservation->setTrip($trip);
        }
    }

    $reservation->setUser($this->getUser());
    $reservation->setDateRes(new \DateTime());
    $reservation->setStatus('confirmed');

    $form = $this->createForm(ReservationType::class, $reservation);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
    $trip = $reservation->getTrip();

    if (!$trip || !$trip->getBus()) {
        $this->addFlash('danger', 'This trip has no bus assigned.');
        return $this->redirectToRoute('app_trip_index');
    }

    $seatNumber = $this->getNextAvailableSeat($trip, $reservationRepository);

    if ($seatNumber === null) {
        $this->addFlash('danger', 'Sorry, this trip is fully booked!');
        return $this->redirectToRoute('app_trip_index');
    }

    $reservation->setSeatNumber($seatNumber);
    $entityManager->persist($reservation);

    // Check if this was the last seat — if so mark trip as full
    $takenSeats = $reservationRepository->findTakenSeats($trip);
    if (count($takenSeats) + 1 >= $trip->getBus()->getCapacity()) {
        $trip->setStatus('full');
    }

    $entityManager->flush();

    $this->addFlash('success', 'Reservation confirmed! Your seat number is ' . $seatNumber . '.');
    return $this->redirectToRoute('app_reservation_index', [], Response::HTTP_SEE_OTHER);
}

    return $this->render('reservation/new.html.twig', [
        'reservation' => $reservation,
        'form' => $form,
    ]);
}

    #[Route('/{id}', name: 'app_reservation_show', methods: ['GET'])]
    public function show(Reservation $reservation): Response
    {
        return $this->render('reservation/show.html.twig', [
            'reservation' => $reservation,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_reservation_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Reservation $reservation, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ReservationType::class, $reservation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Reservation updated successfully!');
            return $this->redirectToRoute('app_reservation_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('reservation/edit.html.twig', [
            'reservation' => $reservation,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/cancel', name: 'app_reservation_cancel', methods: ['POST'])]
    public function cancel(Request $request, Reservation $reservation, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('cancel' . $reservation->getId(), $request->getPayload()->getString('_token'))) {
            $reservation->setStatus('cancelled');
            $entityManager->flush();

            $this->addFlash('success', 'Reservation cancelled successfully!');
        }

        return $this->redirectToRoute('app_reservation_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/{id}', name: 'app_reservation_delete', methods: ['POST'])]
    public function delete(Request $request, Reservation $reservation, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $reservation->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($reservation);
            $entityManager->flush();

            $this->addFlash('danger', 'Reservation deleted.');
        }

        return $this->redirectToRoute('app_reservation_index', [], Response::HTTP_SEE_OTHER);
    }
    private function getNextAvailableSeat(Trip $trip, ReservationRepository $reservationRepository): ?int
    {
        $capacity = $trip->getBus()->getCapacity();

        // Get all active reservations for this trip
        $takenSeats = $reservationRepository->findTakenSeats($trip);

        // Find the first available seat
        for ($seat = 1; $seat <= $capacity; $seat++) {
            if (!in_array($seat, $takenSeats)) {
                return $seat;
            }
        }

        return null; // No seats available
    }
    #[Route('/{id}/invoice', name: 'app_reservation_invoice', methods: ['GET'])]
public function invoice(Reservation $reservation): Response
{
    // Make sure only the owner or admin can download
    if ($reservation->getUser() !== $this->getUser() && !$this->isGranted('ROLE_ADMIN')) {
        throw $this->createAccessDeniedException();
    }

    $html = $this->renderView('reservation/invoice.html.twig', [
        'reservation' => $reservation,
    ]);

    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    $filename = 'invoice-reservation-' . $reservation->getId() . '.pdf';

    return new Response(
        $dompdf->output(),
        200,
        [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]
    );
}
}