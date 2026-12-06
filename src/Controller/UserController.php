<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class UserController extends AbstractController
{
    #[Route('/user', name: 'app_user')]
    public function user(UserRepository $userRepository): Response
    {
        return $this->render('user/index.html.twig', [
            //'controller_name' => 'UserController',
            'users' => $userRepository->findAll(),
        ]);
    }



    #[Route('admin/user/{id}/to/editor', name: 'app_user_to_editor')]
    public function changeRole(EntityManagerInterface $entityManager, User $user): Response
    {
        $user->setRoles(["ROLE_EDITOR", "ROLE_USER"]);

        $entityManager->flush();

        $this->addFlash('success', 'The user role are successfully added to editor');

        return $this->redirectToRoute('app_user');
    }


    #[Route('admin/user/{id}/remove/editor/role', name: 'app_user_remove_editor_role')]
    public function editorRoleRemove(EntityManagerInterface $entityManager, User $user): Response
    {
        $user->setRoles([]);

        $entityManager->flush();

        $this->addFlash('success', 'The editor role has been successfully removed from your user');

        return $this->redirectToRoute('app_user');
    }


    #[Route('admin/user/{id}/remove/', name: 'app_user_remove')]
    public function userRemove(EntityManagerInterface $entityManager, $id, UserRepository $userRepository): Response
    {
        $userFind = $userRepository->find($id);

        $entityManager->remove($userFind);

        $entityManager->flush();

        $this->addFlash('danger', 'Your user has been deleted with success');

        return $this->redirectToRoute('app_user');
    }
}
