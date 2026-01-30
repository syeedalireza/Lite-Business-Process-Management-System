<?php

namespace App\DataFixtures;

use App\Entity\WorkflowInstance;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class WorkflowInstanceFixtures extends Fixture implements DependentFixtureInterface
{
    public const LEAVE_INSTANCE_REFERENCE = 'leave-instance';
    public const PURCHASE_INSTANCE_REFERENCE = 'purchase-instance';

    public function load(ObjectManager $manager): void
    {
        // Leave Approval Instance
        $leaveInstance = new WorkflowInstance();
        $leaveInstance->setProcess($this->getReference(ProcessFixtures::LEAVE_PROCESS_REFERENCE));
        $leaveInstance->setStatus('active');
        $leaveInstance->setCurrentState('awaiting_manager_approval');
        $leaveInstance->setVariables([
            'employeeId' => 123,
            'leaveType' => 'annual',
            'startDate' => '2026-02-10',
            'endDate' => '2026-02-14',
            'days' => 5,
        ]);
        $manager->persist($leaveInstance);
        $this->addReference(self::LEAVE_INSTANCE_REFERENCE, $leaveInstance);

        // Purchase Order Instance
        $purchaseInstance = new WorkflowInstance();
        $purchaseInstance->setProcess($this->getReference(ProcessFixtures::PURCHASE_PROCESS_REFERENCE));
        $purchaseInstance->setStatus('active');
        $purchaseInstance->setCurrentState('pending_approval');
        $purchaseInstance->setVariables([
            'requesterId' => 456,
            'amount' => 15000.00,
            'vendor' => 'Office Supplies Inc',
            'items' => ['Laptops', 'Monitors', 'Keyboards'],
        ]);
        $manager->persist($purchaseInstance);
        $this->addReference(self::PURCHASE_INSTANCE_REFERENCE, $purchaseInstance);

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            ProcessFixtures::class,
        ];
    }
}
