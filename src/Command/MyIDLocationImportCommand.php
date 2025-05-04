<?php

namespace App\Command;

use App\Action\Location\CreateLocationAction;
use App\Action\Location\GetLocationByCodeAction;
use App\Manager\LocationManager;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'app:myid-location:import',
    description: 'Import locations from csv file',
)]
class MyIDLocationImportCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $em,
        private GetLocationByCodeAction $getLocationByCodeAction,
        private CreateLocationAction $createLocationAction
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addOption('file', '-f', InputOption::VALUE_REQUIRED, 'The csv file is required.')
            ->addOption('delimiter', '-d', InputOption::VALUE_OPTIONAL, 'The csv delimiter is optional.', ',')
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $file = $input->getOption('file');
        $delimiter = $input->getOption('delimiter');
        if (!$file) {
            $output->writeln('The csv file is required.');

            return Command::FAILURE;
        }

        if (!\is_readable($file)) {
            $output->writeln('The csv file is not readable.');

            return Command::FAILURE;
        }

        $row = 0;
        if (($handle = \fopen($file, 'r')) !== false) {
            while (($data = \fgetcsv($handle, 1000, $delimiter)) !== false) {
                ++$row;

                if ($row <= 1) {
                    continue;
                }

                if (($this->getLocationByCodeAction)($data[3])) {
                    continue;
                }

                $parent = null;
                if ($data[4]) {
                    $parent = ($this->getLocationByCodeAction)($data[4]);

                    if (!$parent) {
                        $parent = ($this->createLocationAction)(
                            ['uz' => $data[1], 'uzc' => $data[0], 'ru' => $data[2]],
                            $data[3]
                        );
                    }
                }

                $location = ($this->createLocationAction)(
                    ['uz' => $data[1], 'uzc' => $data[0], 'ru' => $data[2]],
                    $data[3],
                    $parent
                );
            }

            \fclose($handle);
        }
        $output->writeln('Locations imported. How many: ' . $row);

        return Command::SUCCESS;
    }
}
