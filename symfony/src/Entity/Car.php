<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'cars')]
#[ORM\UniqueConstraint(name: 'uniq_cars_plate',columns: ['plate'])]
#[ORM\UniqueConstraint(name: 'uniq_cars_vin',columns: ['vin'])]
class Car
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id=null;

    #[ORM\ManyToOne(targetEntity: Client::class,fetch: 'EAGER')]
    #[ORM\JoinColumn(name: 'client_id',nullable: false,onDelete: 'RESTRICT')]
    private ?Client $client=null;

    #[ORM\Column(length: 40)]
    private string $brand='';

    #[ORM\Column(length: 60)]
    private string $model='';

    #[ORM\Column(length: 15)]
    private string $plate='';

    #[ORM\Column]
    private int $year=0;

    #[ORM\Column(length: 17,nullable: true)]
    private ?string $vin=null;

    /**
     * @return int|null
     */
    public function getId(): ?int { return $this->id; }
    /**
     * @return Client|null
     */
    public function getClient(): ?Client { return $this->client; }
    /**
     * @param Client $value
     * @return self
     */
    public function setClient(Client $value): self { $this->client=$value;return $this; }
    /**
     * @return string
     */
    public function getBrand(): string { return $this->brand; }
    /**
     * @param string $value
     * @return self
     */
    public function setBrand(string $value): self { $this->brand=$value;return $this; }
    /**
     * @return string
     */
    public function getModel(): string { return $this->model; }
    /**
     * @param string $value
     * @return self
     */
    public function setModel(string $value): self { $this->model=$value;return $this; }
    /**
     * @return string
     */
    public function getPlate(): string { return $this->plate; }
    /**
     * @param string $value
     * @return self
     */
    public function setPlate(string $value): self { $this->plate=$value;return $this; }
    /**
     * @return int
     */
    public function getYear(): int { return $this->year; }
    /**
     * @param int $value
     * @return self
     */
    public function setYear(int $value): self { $this->year=$value;return $this; }
    /**
     * @return string|null
     */
    public function getVin(): ?string { return $this->vin; }
    /**
     * @param string|null $value
     * @return self
     */
    public function setVin(?string $value): self { $this->vin=$value;return $this; }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return ['id'=>$this->id,
            'client_id'=>$this->client?->getId(),
            'brand'=>$this->brand,
            'model'=>$this->model,
            'plate'=>$this->plate,
            'year'=>$this->year,
            'vin'=>$this->vin,
            'client_name'=>$this->client?->getName()];
    }
}
