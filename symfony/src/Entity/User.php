<?php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;

#[ORM\Entity(repositoryClass: \App\Repository\UserRepository::class)]
#[ORM\Table(name: 'users')]
#[UniqueEntity(fields: ['email'],message: 'Email вже зареєстровано')]
#[ORM\UniqueConstraint(name: 'uniq_users_email',columns: ['email'])]
class User implements UserInterface,PasswordAuthenticatedUserInterface
{
    #[ORM\Id,ORM\GeneratedValue,ORM\Column]
    private ?int $id=null;
    #[ORM\Column(length: 100)]
    #[Assert\NotBlank,Assert\Length(min: 2,max: 100)]
    private string $name='';
    #[ORM\Column(length: 180)]
    #[Assert\NotBlank,Assert\Email,Assert\Length(max: 180)]
    private string $email='';
    #[ORM\Column(length: 255)]
    private string $password='';
    #[ORM\Column(length: 16)]
    private string $role='Client';
    #[ORM\Column(name: 'token_version',options: ['default'=>0])]
    private int $tokenVersion=0;
    /**
     * @return int|null
     */
    public function getId(): ?int { return $this->id; }
    /**
     * @return string
     */
    public function getName(): string { return $this->name; }
    /**
     * @param string $value
     * @return self
     */
    public function setName(string $value): self { $this->name=$value;return $this; }
    /**
     * @return string
     */
    public function getEmail(): string { return $this->email; }
    /**
     * @param string $value
     * @return self
     */
    public function setEmail(string $value): self { $this->email=$value;return $this; }
    /**
     * @return string
     */
    public function getPassword(): string { return $this->password; }
    /**
     * @param string $value
     * @return self
     */
    public function setPassword(string $value): self { $this->password=$value;return $this; }
    /**
     * @return string
     */
    public function getRole(): string { return $this->role; }
    /**
     * @param string $value
     * @return self
     */
    public function setRole(string $value): self { if(!in_array($value,['Client','Manager','Admin'],true)) throw new \InvalidArgumentException('Invalid role');$this->role=$value;return $this; }
    /**
     * @return int
     */
    public function getTokenVersion(): int { return $this->tokenVersion; }
    /**
     * @return void
     */
    public function revoke(): void { $this->tokenVersion++; }
    /**
     * @return array
     */
    public function getRoles(): array { return ['ROLE_'.strtoupper($this->role)]; }
    /**
     * @return string
     */
    public function getUserIdentifier(): string { return $this->email; }
    /**
     * @return void
     */
    public function eraseCredentials(): void {}
    /**
     * @return array
     */
    public function toArray(): array { return ['id'=>$this->id,'name'=>$this->name,'email'=>$this->email,'role'=>$this->role]; }
}
