<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        // Créer un utilisateur administrateur
        $admin = new User();
        $admin->setEmail('admin@univet.com');
        $admin->setFirstName('Admin');
        $admin->setLastName('UniVet');
        $admin->setPhone('0123456789');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setIsActive(true);

        $hashedPassword = $this->passwordHasher->hashPassword($admin, 'password');
        $admin->setPassword($hashedPassword);

        $manager->persist($admin);
        $this->addReference('user_admin', $admin);

        // Créer un utilisateur vétérinaire
        $vet = new User();
        $vet->setEmail('vet@univet.com');
        $vet->setFirstName('Dr. Marie');
        $vet->setLastName('Dubois');
        $vet->setPhone('0123456788');
        $vet->setRoles(['ROLE_VET']);
        $vet->setIsActive(true);

        $hashedPassword = $this->passwordHasher->hashPassword($vet, 'vet123');
        $vet->setPassword($hashedPassword);

        $manager->persist($vet);
        $this->addReference('user_vet', $vet);

        // Créer un utilisateur secrétaire
        $secretary = new User();
        $secretary->setEmail('secretary@univet.com');
        $secretary->setFirstName('Sophie');
        $secretary->setLastName('Martin');
        $secretary->setPhone('0123456787');
        $secretary->setRoles(['ROLE_SECRETARY']);
        $secretary->setIsActive(true);

        $hashedPassword = $this->passwordHasher->hashPassword($secretary, 'secretary123');
        $secretary->setPassword($hashedPassword);

        $manager->persist($secretary);
        $this->addReference('user_secretary', $secretary);

        // Créer un utilisateur client
        $client = new User();
        $client->setEmail('client@univet.com');
        $client->setFirstName('Jean');
        $client->setLastName('Dupont');
        $client->setPhone('0123456786');
        $client->setRoles(['ROLE_USER']);
        $client->setIsActive(true);

        $hashedPassword = $this->passwordHasher->hashPassword($client, 'client123');
        $client->setPassword($hashedPassword);

        $manager->persist($client);
        $this->addReference('user_client', $client);

        // Créer un utilisateur inactif pour les tests
        $inactiveUser = new User();
        $inactiveUser->setEmail('inactive@univet.com');
        $inactiveUser->setFirstName('Inactif');
        $inactiveUser->setLastName('Test');
        $inactiveUser->setPhone('0123456785');
        $inactiveUser->setRoles(['ROLE_USER']);
        $inactiveUser->setIsActive(false);

        $hashedPassword = $this->passwordHasher->hashPassword($inactiveUser, 'inactive123');
        $inactiveUser->setPassword($hashedPassword);

        $manager->persist($inactiveUser);
        $this->addReference('user_inactive', $inactiveUser);

        // Créer plusieurs vétérinaires supplémentaires
        $vets = [
            ['email' => 'vet1@univet.com', 'firstName' => 'Dr. Pierre', 'lastName' => 'Leroy', 'phone' => '0123456784'],
            ['email' => 'vet2@univet.com', 'firstName' => 'Dr. Anne', 'lastName' => 'Moreau', 'phone' => '0123456783'],
            ['email' => 'vet3@univet.com', 'firstName' => 'Dr. Thomas', 'lastName' => 'Bernard', 'phone' => '0123456782'],
        ];

        foreach ($vets as $index => $vetData) {
            $vet = new User();
            $vet->setEmail($vetData['email']);
            $vet->setFirstName($vetData['firstName']);
            $vet->setLastName($vetData['lastName']);
            $vet->setPhone($vetData['phone']);
            $vet->setRoles(['ROLE_VET']);
            $vet->setIsActive(true);

            $hashedPassword = $this->passwordHasher->hashPassword($vet, 'vet123');
            $vet->setPassword($hashedPassword);

            $manager->persist($vet);
            $this->addReference('user_vet_' . ($index + 1), $vet);
        }

        // Créer plusieurs clients supplémentaires
        $clients = [
            ['email' => 'client1@univet.com', 'firstName' => 'Marie', 'lastName' => 'Durand', 'phone' => '0123456781'],
            ['email' => 'client2@univet.com', 'firstName' => 'Paul', 'lastName' => 'Rousseau', 'phone' => '0123456780'],
            ['email' => 'client3@univet.com', 'firstName' => 'Julie', 'lastName' => 'Petit', 'phone' => '0123456779'],
            ['email' => 'client4@univet.com', 'firstName' => 'Marc', 'lastName' => 'Garcia', 'phone' => '0123456778'],
        ];

        foreach ($clients as $index => $clientData) {
            $client = new User();
            $client->setEmail($clientData['email']);
            $client->setFirstName($clientData['firstName']);
            $client->setLastName($clientData['lastName']);
            $client->setPhone($clientData['phone']);
            $client->setRoles(['ROLE_USER']);
            $client->setIsActive(true);

            $hashedPassword = $this->passwordHasher->hashPassword($client, 'client123');
            $client->setPassword($hashedPassword);

            $manager->persist($client);
            $this->addReference('user_client_' . ($index + 1), $client);
        }

        $manager->flush();
    }
}
