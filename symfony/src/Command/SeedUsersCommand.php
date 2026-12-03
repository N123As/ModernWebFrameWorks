<?php
namespace App\Command;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\HttpKernel\KernelInterface;
#[AsCommand(name: 'app:seed-users')]
class SeedUsersCommand extends Command
{
    /**
     * @param EntityManagerInterface $em
     * @param KernelInterface $kernel
     * @return void
     */
    public function __construct(private EntityManagerInterface $em,private KernelInterface $kernel) { parent::__construct(); }
    /**
     * @param InputInterface $input
     * @param OutputInterface $output
     * @return int
     */
    protected function execute(InputInterface $input,OutputInterface $output): int {
        $file=dirname($this->kernel->getProjectDir()).'/.local/accounts.json';
        foreach(json_decode(file_get_contents($file),true,512,JSON_THROW_ON_ERROR) as $account) {
            if($this->em->getRepository(User::class)->findOneBy(['email'=>$account['email']])) continue;
            $user=(new User())->setName($account['name'])->setEmail($account['email'])->setRole($account['role'])->setPassword(password_hash($account['password'],PASSWORD_BCRYPT));
            $this->em->persist($user);
        }
        $this->em->flush();$output->writeln('Accounts ready');return Command::SUCCESS;
    }
}
