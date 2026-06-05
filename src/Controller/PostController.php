<?php

namespace App\Controller;

use App\Entity\Post;
use App\Form\PostType;
use App\Repository\PostRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/post')]
final class PostController extends AbstractController
{
    #[Route(name: 'app_post_index', methods: ['GET'])]
    public function index(PostRepository $postRepository): Response
    {
        return $this->render('post/index.html.twig', [
            'posts' => $postRepository->findby(['isPublished'=>true],['createdAt' => 'DESC']),
        ]);
    }

    #[Route('/new', name: 'app_post_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $post = new Post();
        $form = $this->createForm(PostType::class, $post);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if($post->getPublishedAt()!=null){
                $post->setIsPublished(true);
                if($post->getPublishedAt()<$post->getCreatedAt()){
                    $this->addFlash('danger', 'l article ne doit pas etre publié dans le passé');
                    return $this->redirectToRoute('app_post_new', [], Response::HTTP_SEE_OTHER);
                }
            }
            else{
                $post->setIsPublished(false);
            }
            $entityManager->persist($post);
            $entityManager->flush();

            return $this->redirectToRoute('app_post_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('post/new.html.twig', [
            'post' => $post,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_post_show', methods: ['GET'])]
    public function show(Post $post): Response
    {
        return $this->render('post/show.html.twig', [
            'post' => $post,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_post_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Post $post, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(PostType::class, $post);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_post_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('post/edit.html.twig', [
            'post' => $post,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_post_delete', methods: ['POST'])]
    public function delete(Request $request, Post $post, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$post->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($post);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_post_index', [], Response::HTTP_SEE_OTHER);
    }
     #[Route('/post/{title}',name: 'app_post_title', methods: ['GET'])]
    public function rechercheParTitle(Request $request,PostRepository $postRepository,$title): Response
    {
        $tt = $request->query->get('tt');
        return $this->render('post/indexonepost.html.twig', [
            'posts' => $postRepository->findPostByTitle($tt),
        ]);
    }
    #[Route('/category/{id}/posts', name: 'app_category_pst', methods: ['GET'])]
    public function getPostsParCategory(PostRepository $postRepository,$id){
        return $this->render('post/index.html.twig', [
            'posts' => $postRepository->findby(['category'=>$id],['createdAt' => 'DESC']),
        ]);
    }
}
