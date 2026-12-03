<?php

namespace App\Command;

use App\Entity\{Client,Car,Service,Repair,Part,RepairPart};
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'app:seed-garage',description: 'Додати навчальні дані автосервісу')]
class SeedGarageCommand extends Command
{
    /**
     * @param EntityManagerInterface $em
     * @return void
     */
    public function __construct(private EntityManagerInterface $em) { parent::__construct(); }

    /**
     * @param InputInterface $input
     * @param OutputInterface $output
     * @return int
     */
    protected function execute(InputInterface $input,OutputInterface $output): int
    {
        $get=function(string $class,array $find,array $values) {
            $row=$this->em->getRepository($class)->findOneBy($find);
            if($row) return $row;
            $row=new $class();
            foreach($values as $field=>$value) { $set='set'.ucfirst($field);$row->$set($value); }
            $this->em->persist($row);$this->em->flush();
            return $row;
        };
        $client=$get(Client::class,['phone'=>'+380000000001'],['name'=>'Тестовий клієнт','phone'=>'+380000000001','email'=>'client@example.test']);
        $car=$get(Car::class,['plate'=>'АА1234КВ'],['client'=>$client,'brand'=>'Skoda','model'=>'Octavia','plate'=>'АА1234КВ','year'=>2018,'vin'=>null]);
        $service=$get(Service::class,['name'=>'Заміна оливи'],['name'=>'Заміна оливи','description'=>'Заміна моторної оливи та фільтра','price'=>'800.00','duration'=>45]);
        $part=$get(Part::class,['code'=>'FILTER-001'],['name'=>'Масляний фільтр','code'=>'FILTER-001','price'=>'150.00','stock'=>10]);
        $repair=$get(Repair::class,['car'=>$car,'service'=>$service],['car'=>$car,'service'=>$service,'repairDate'=>new \DateTimeImmutable('today'),'status'=>'new','price'=>'800.00','notes'=>'Навчальний приклад']);
        $get(RepairPart::class,['repair'=>$repair,'part'=>$part],['repair'=>$repair,'part'=>$part,'quantity'=>1,'price'=>'150.00']);
        $output->writeln('Навчальні записи додано без дублювання.');
        return Command::SUCCESS;
    }
}
