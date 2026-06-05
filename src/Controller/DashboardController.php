<?php

namespace App\Controller;

use App\Repository\BusRepository;
use App\Repository\ReservationRepository;
use App\Repository\TripRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractController
{
    #[Route('/admin/dashboard', name: 'app_dashboard')]
    public function index(
        BusRepository $busRepository,
        TripRepository $tripRepository,
        ReservationRepository $reservationRepository,
        UserRepository $userRepository
    ): Response {
        $totalBuses = count($busRepository->findAll());
        $totalTrips = count($tripRepository->findAll());
        $totalReservations = count($reservationRepository->findAll());
        $totalUsers = count($userRepository->findAll());

        $confirmedReservations = count($reservationRepository->findBy(['status' => 'confirmed']));
        $cancelledReservations = count($reservationRepository->findBy(['status' => 'cancelled']));
        $activeTrips = count($tripRepository->findBy(['status' => 'active']));
        $activeBuses = count($busRepository->findBy(['status' => 'active']));

        $latestReservations = $reservationRepository->findBy([], ['dateRes' => 'DESC'], 5);

        return $this->render('dashboard/index.html.twig', [
            'totalBuses' => $totalBuses,
            'totalTrips' => $totalTrips,
            'totalReservations' => $totalReservations,
            'totalUsers' => $totalUsers,
            'confirmedReservations' => $confirmedReservations,
            'cancelledReservations' => $cancelledReservations,
            'activeTrips' => $activeTrips,
            'activeBuses' => $activeBuses,
            'latestReservations' => $latestReservations,
        ]);
    }
}