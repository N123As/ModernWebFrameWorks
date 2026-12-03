<?php

namespace App\Entity;

use App\Repository\ServiceRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ServiceRepository::class)]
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

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    private string $price='0.00';

    #[ORM\Column]
    private int $duration=1;

    /**
     * @return int|null
     */
    public function getId(): ?int { return $this->id; }
    /**
     * @return string
     */
    public function getName(): string { return $this->name; }
    /**
     * @param string $name
     * @return self
     */
    public function setName(string $name): self { $this->name=$name; return $this; }
    /**
     * @return string
     */
    public function getDescription(): string { return $this->description; }
    /**
     * @param string $description
     * @return self
     */
    public function setDescription(string $description): self { $this->description=$description; return $this; }
    /**
     * @return string
     */
    public function getPrice(): string { return number_format((float)$this->price,2,'.',''); }
    /**
     * @param string $price
     * @return self
     */
    public function setPrice(string $price): self { $this->price=$price; return $this; }
    /**
     * @return int
     */
    public function getDuration(): int { return $this->duration; }
    /**
     * @param int $duration
     * @return self
     */
    public function setDuration(int $duration): self { $this->duration=$duration; return $this; }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return ['id'=>$this->id,'name'=>$this->name,'description'=>$this->description,
            'price'=>$this->getPrice(),'duration'=>$this->duration];
    }
}
