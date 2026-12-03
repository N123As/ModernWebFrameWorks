<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: \App\Repository\ServiceRepository::class)]
#[ORM\Table(name: 'services')]
class Service
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id=null;

    #[ORM\Column(length: 100)]
    private string $name='';

    #[ORM\Column(type: 'text')]
    private string $description='';

    #[ORM\Column(type: 'decimal',precision: 10,scale: 2)]
    private string $price='0.00';

    #[ORM\Column]
    private int $duration=0;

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
    public function getDescription(): string { return $this->description; }
    /**
     * @param string $value
     * @return self
     */
    public function setDescription(string $value): self { $this->description=$value;return $this; }
    /**
     * @return string
     */
    public function getPrice(): string { return number_format((float)$this->price,2,'.',''); }
    /**
     * @param string $value
     * @return self
     */
    public function setPrice(string $value): self { $this->price=$value;return $this; }
    /**
     * @return int
     */
    public function getDuration(): int { return $this->duration; }
    /**
     * @param int $value
     * @return self
     */
    public function setDuration(int $value): self { $this->duration=$value;return $this; }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return ['id'=>$this->id,
            'name'=>$this->name,
            'description'=>$this->description,
            'price'=>$this->getPrice(),
            'duration'=>$this->duration];
    }
}
