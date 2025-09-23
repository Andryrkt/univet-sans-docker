<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\LoginFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class SecurityController extends AbstractController
{
    #[Route(path: '/login', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils, Request $request): Response
    {
        // Si l'utilisateur est déjà connecté, rediriger vers la page d'accueil
        $user = $this->getUser();
        if ($user && $user->getEmail()) {
            return $this->redirectToRoute('app_demo');
        }

        // DEBUG: Vérifier les données reçues du formulaire
        if ($request->isMethod('POST')) {
            $email = $request->request->get('email');
            $password = $request->request->get('password');
            $rememberMe = $request->request->get('_remember_me');

            // Log des données reçues (à supprimer en production)
            error_log("=== DEBUG CONNEXION ===");
            error_log("Email reçu: " . ($email ?: 'VIDE'));
            error_log("Mot de passe reçu: " . ($password ? 'PRÉSENT' : 'VIDE'));
            error_log("Se souvenir: " . ($rememberMe ? 'OUI' : 'NON'));
            error_log("Méthode: " . $request->getMethod());
            error_log("======================");
        }

        // Récupérer l'erreur de connexion s'il y en a une
        $error = $authenticationUtils->getLastAuthenticationError();

        // Dernier nom d'utilisateur saisi par l'utilisateur
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('security/login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error
        ]);
    }

    #[Route(path: '/logout', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException('Cette méthode peut être vide - elle sera interceptée par la clé de déconnexion de votre firewall.');
    }

    #[Route(path: '/create-test-user', name: 'app_create_test_user')]
    public function createTestUser(EntityManagerInterface $entityManager, UserPasswordHasherInterface $passwordHasher): Response
    {
        // Vérifier si l'utilisateur de test existe déjà
        $existingUser = $entityManager->getRepository(User::class)->findOneBy(['email' => 'admin@univet.com']);

        if ($existingUser) {
            return new Response('Utilisateur de test déjà créé ! Email: admin@univet.com, Mot de passe: password');
        }

        // Créer un nouvel utilisateur de test
        $user = new User();
        $user->setEmail('admin@univet.com');
        $user->setFirstName('Admin');
        $user->setLastName('UniVet');
        $user->setPhone('0123456789');
        $user->setRoles(['ROLE_ADMIN']);
        $user->setIsActive(true);

        // Hasher le mot de passe
        $hashedPassword = $passwordHasher->hashPassword($user, 'password');
        $user->setPassword($hashedPassword);

        // Sauvegarder en base de données
        $entityManager->persist($user);
        $entityManager->flush();

        return new Response('Utilisateur de test créé avec succès ! Email: admin@univet.com, Mot de passe: password');
    }
}
