<?php

namespace App\Command;

use App\Entity\Service;
use App\Repository\ServiceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'app:seed-services',description: 'Додати приклади послуг автосервісу')]
class SeedServicesCommand extends Command
{
    /**
     * @param EntityManagerInterface $em
     * @param ServiceRepository $repo
     * @return void
     */
    public function __construct(private EntityManagerInterface $em,private ServiceRepository $repo)
    {
        parent::__construct();
    }

    /**
     * @param InputInterface $input
     * @param OutputInterface $output
     * @return int
     */
    protected function execute(InputInterface $input,OutputInterface $output): int
    {
        $items=[['Заміна оливи','Заміна моторної оливи та фільтра','800.00',45],
            ['Діагностика авто','Комп’ютерна діагностика систем автомобіля','500.00',30],
            ['Шиномонтаж','Заміна та балансування чотирьох коліс','1200.00',60]];
        $count=0;
        foreach($items as [$name,$description,$price,$duration]) {
            if($this->repo->findOneBy(['name'=>$name])) continue;
            $service=(new Service())->setName($name)->setDescription($description)->setPrice($price)->setDuration($duration);
            $this->em->persist($service);
            $count++;
        }
        $this->em->flush();
        $output->writeln('Додано послуг: '.$count);
        return Command::SUCCESS;
    }
}
