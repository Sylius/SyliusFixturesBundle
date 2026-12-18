<?php

/*
 * This file is part of the Sylius package.
 *
 * (c) Sylius Sp. z o.o.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace Sylius\Bundle\FixturesBundle\Command;

use Sylius\Bundle\FixturesBundle\Fixture\FixtureRegistryInterface;
use Sylius\Bundle\FixturesBundle\Suite\SuiteInterface;
use Sylius\Bundle\FixturesBundle\Suite\SuiteRegistryInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'sylius:fixtures:list', description: 'Lists available fixtures')]
final class FixturesListCommand extends Command
{
    public function __construct(
        private SuiteRegistryInterface $suiteRegistry,
        private FixtureRegistryInterface $fixtureRegistry,
    ) {
        parent::__construct(null);
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $this->listSuites($io);
        $this->listFixtures($io);

        return Command::SUCCESS;
    }

    private function listSuites(SymfonyStyle $io): void
    {
        $io->section('Available suites');

        $suiteNames = array_map(
            static fn (SuiteInterface $suite): string => $suite->getName(),
            $this->suiteRegistry->getSuites(),
        );

        if ([] === $suiteNames) {
            $io->note('No suites have been configured.');

            return;
        }

        $io->listing($suiteNames);
    }

    private function listFixtures(SymfonyStyle $io): void
    {
        $io->section('Available fixtures');

        $fixtureNames = array_keys($this->fixtureRegistry->getFixtures());

        if ([] === $fixtureNames) {
            $io->note('No fixtures have been registered.');

            return;
        }

        $io->listing($fixtureNames);
    }
}
