<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    public const ADMIN_USER_REFERENCE = 'admin-user';
    public const MANAGER_USER_REFERENCE = 'manager-user';
    public const REGULAR_USER_REFERENCE = 'regular-user';

    public function __construct(
        private UserPasswordHasherInterface $passwordHasher
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        // Admin user
        $admin = new User();
        $admin->setEmail('admin@litebpms.com');
        $admin->setName('System Administrator');
        $admin->setRoles(['ROLE_USER', 'ROLE_ADMIN']);
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'admin123'));
        $manager->persist($admin);
        $this->addReference(self::ADMIN_USER_REFERENCE, $admin);

        // Manager user
        $manager_user = new User();
        $manager_user->setEmail('manager@litebpms.com');
        $manager_user->setName('Department Manager');
        $manager_user->setRoles(['ROLE_USER', 'ROLE_MANAGER']);
        $manager_user->setPassword($this->passwordHasher->hashPassword($manager_user, 'manager123'));
        $manager->persist($manager_user);
        $this->addReference(self::MANAGER_USER_REFERENCE, $manager_user);

        // Regular test users
        for ($i = 1; $i <= 5; $i++) {
            $user = new User();
            $user->setEmail("user{$i}@litebpms.com");
            $user->setName("Test User {$i}");
            $user->setPassword($this->passwordHasher->hashPassword($user, 'password123'));
            $manager->persist($user);

            if ($i === 1) {
                $this->addReference(self::REGULAR_USER_REFERENCE, $user);
            }
        }

        $manager->flush();
    }
}
