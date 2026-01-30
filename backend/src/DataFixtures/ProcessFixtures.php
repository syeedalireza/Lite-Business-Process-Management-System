<?php

namespace App\DataFixtures;

use App\Entity\Process;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ProcessFixtures extends Fixture
{
    public const LEAVE_PROCESS_REFERENCE = 'leave-process';
    public const PURCHASE_PROCESS_REFERENCE = 'purchase-process';

    public function load(ObjectManager $manager): void
    {
        // Leave Approval Process
        $leaveProcess = new Process();
        $leaveProcess->setName('Leave Approval Workflow');
        $leaveProcess->setDescription('Employee leave request approval process with manager and HR approval');
        $leaveProcess->setProcessKey('leave_approval_v1');
        $leaveProcess->setStatus('active');
        $leaveProcess->setVersion(1);
        $manager->persist($leaveProcess);
        $this->addReference(self::LEAVE_PROCESS_REFERENCE, $leaveProcess);

        // Purchase Order Process
        $purchaseProcess = new Process();
        $purchaseProcess->setName('Purchase Order Approval');
        $purchaseProcess->setDescription('Purchase order approval workflow with budget validation');
        $purchaseProcess->setProcessKey('purchase_order_v1');
        $purchaseProcess->setStatus('active');
        $purchaseProcess->setVersion(1);
        $manager->persist($purchaseProcess);
        $this->addReference(self::PURCHASE_PROCESS_REFERENCE, $purchaseProcess);

        // Expense Reimbursement Process
        $expenseProcess = new Process();
        $expenseProcess->setName('Expense Reimbursement');
        $expenseProcess->setDescription('Employee expense reimbursement approval process');
        $expenseProcess->setProcessKey('expense_reimbursement_v1');
        $expenseProcess->setStatus('draft');
        $expenseProcess->setVersion(1);
        $manager->persist($expenseProcess);

        // Onboarding Process
        $onboardingProcess = new Process();
        $onboardingProcess->setName('Employee Onboarding');
        $onboardingProcess->setDescription('New employee onboarding workflow');
        $onboardingProcess->setProcessKey('onboarding_v1');
        $onboardingProcess->setStatus('active');
        $onboardingProcess->setVersion(1);
        $manager->persist($onboardingProcess);

        $manager->flush();
    }
}
