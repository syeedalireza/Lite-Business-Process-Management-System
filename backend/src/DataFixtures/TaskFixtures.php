<?php

namespace App\DataFixtures;

use App\Entity\Task;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class TaskFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        // Leave Approval Tasks
        $managerReviewTask = new Task();
        $managerReviewTask->setName('Manager Review - Annual Leave Request');
        $managerReviewTask->setDescription('Review and approve the annual leave request');
        $managerReviewTask->setInstance($this->getReference(WorkflowInstanceFixtures::LEAVE_INSTANCE_REFERENCE));
        $managerReviewTask->setAssignee($this->getReference(UserFixtures::MANAGER_USER_REFERENCE));
        $managerReviewTask->setTaskKey('manager_review_leave');
        $managerReviewTask->setStatus('pending');
        $managerReviewTask->setPriority(5);
        $managerReviewTask->setFormData([
            'leaveType' => 'annual',
            'days' => 5,
            'dates' => '2026-02-10 to 2026-02-14',
        ]);
        $manager->persist($managerReviewTask);

        // Purchase Order Tasks
        $budgetCheckTask = new Task();
        $budgetCheckTask->setName('Budget Verification - Office Equipment');
        $budgetCheckTask->setDescription('Verify budget availability for purchase order');
        $budgetCheckTask->setInstance($this->getReference(WorkflowInstanceFixtures::PURCHASE_INSTANCE_REFERENCE));
        $budgetCheckTask->setAssignee($this->getReference(UserFixtures::ADMIN_USER_REFERENCE));
        $budgetCheckTask->setTaskKey('budget_check_po');
        $budgetCheckTask->setStatus('in_progress');
        $budgetCheckTask->setPriority(8);
        $budgetCheckTask->setFormData([
            'amount' => 15000.00,
            'budgetCode' => 'IT-2026-Q1',
        ]);
        $manager->persist($budgetCheckTask);

        // Sample completed task
        $completedTask = new Task();
        $completedTask->setName('Document Review - Completed');
        $completedTask->setDescription('Review project documentation');
        $completedTask->setInstance($this->getReference(WorkflowInstanceFixtures::LEAVE_INSTANCE_REFERENCE));
        $completedTask->setAssignee($this->getReference(UserFixtures::REGULAR_USER_REFERENCE));
        $completedTask->setTaskKey('doc_review_completed');
        $completedTask->setStatus('completed');
        $completedTask->setPriority(3);
        $completedTask->setCompletedAt(new \DateTimeImmutable('-2 days'));
        $manager->persist($completedTask);

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
            WorkflowInstanceFixtures::class,
        ];
    }
}
