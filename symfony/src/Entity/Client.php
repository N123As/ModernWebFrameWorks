<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'clients')]
#[ORM\UniqueConstraint(name: 'uniq_clients_phone',columns: ['phone'])]
class Client
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id=null;

    #[ORM\Column(length: 100)]
    private string $name='';

    #[ORM\Column(length: 16)]
    private string $phone='';

    #[ORM\Column(length: 120,nullable: true)]
    private ?string $email=null;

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
    public function getPhone(): string { return $this->phone; }
    /**
     * @param string $value
     * @return self
     */
    public function setPhone(string $value): self { $this->phone=$value;return $this; }
    /**
     * @return string|null
     */
    public function getEmail(): ?string { return $this->email; }
    /**
     * @param string|null $value
     * @return self
     */
    public function setEmail(?string $value): self { $this->email=$value;return $this; }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return ['id'=>$this->id,
            'name'=>$this->name,
            'phone'=>$this->phone,
            'email'=>$this->email];
    }
}
