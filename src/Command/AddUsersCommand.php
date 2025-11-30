<?php

namespace App\Command;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'add-users',
    description: 'Add some generic users',
)]
class AddUsersCommand extends Command
{

    public function __construct(private EntityManagerInterface $manager) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('imie', InputArgument::REQUIRED, 'imię użytkownika')
            ->addArgument('nazwisko', InputArgument::REQUIRED, 'nazwisko użytkownika')
            ->addArgument('email', InputArgument::REQUIRED, 'e-mail użytkownika')
            ->addArgument('type', InputArgument::OPTIONAL, 'typ użytkownika [ 1 => Strażak, 2 => Nadzorca]', 1)
            // ->addOption('option1', null, InputOption::VALUE_NONE, 'Option description')
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $imie = $input->getArgument('imie');
        $nazwisko = $input->getArgument('nazwisko');
        $email = $input->getArgument('email');
        $type = $input->getArgument('type');

        // $user = User::create($imie, $nazwisko, $email, $type);
        // $this->manager->persist($user);
        // $this->manager->flush();

        // if ($imie) {
        //     $io->note(sprintf('You passed an argument: %s', $imie));
        // }

        // if ($input->getOption('option1')) {
        // }

        $io->success('User is saved');

        return Command::SUCCESS;
    }
}
