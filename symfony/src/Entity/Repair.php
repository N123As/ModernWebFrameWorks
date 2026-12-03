<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'repairs')]
class Repair
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id=null;

    #[ORM\ManyToOne(targetEntity: Car::class,fetch: 'EAGER')]
    #[ORM\JoinColumn(name: 'car_id',nullable: false,onDelete: 'RESTRICT')]
    private ?Car $car=null;

    #[ORM\ManyToOne(targetEntity: Service::class,fetch: 'EAGER')]
    #[ORM\JoinColumn(name: 'service_id',nullable: false,onDelete: 'RESTRICT')]
    private ?Service $service=null;

    #[ORM\Column(name: 'repair_date',type: 'date_immutable')]
    private ?\DateTimeImmutable $repairDate=null;

    #[ORM\Column(length: 20)]
    private string $status='new';

    #[ORM\Column(type: 'decimal',precision: 10,scale: 2)]
    private string $price='0.00';

    #[ORM\Column(type: 'text')]
    private string $notes='';

    /**
     * @return int|null
     */
    public function getId(): ?int { return $this->id; }
    /**
     * @return Car|null
     */
    public function getCar(): ?Car { return $this->car; }
    /**
     * @param Car $value
     * @return self
     */
    public function setCar(Car $value): self { $this->car=$value;return $this; }
    /**
     * @return Service|null
     */
    public function getService(): ?Service { return $this->service; }
    /**
     * @param Service $value
     * @return self
     */
    public function setService(Service $value): self { $this->service=$value;return $this; }
    /**
     * @return \DateTimeImmutable|null
     */
    public function getRepairdate(): ?\DateTimeImmutable { return $this->repairDate; }
    /**
     * @param \DateTimeImmutable $value
     * @return self
     */
    public function setRepairdate(\DateTimeImmutable $value): self { $this->repairDate=$value;return $this; }
    /**
     * @return string
     */
    public function getStatus(): string { return $this->status; }
    /**
     * @param string $value
     * @return self
     */
    public function setStatus(string $value): self { $this->status=$value;return $this; }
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
     * @return string
     */
    public function getNotes(): string { return $this->notes; }
    /**
     * @param string $value
     * @return self
     */
    public function setNotes(string $value): self { $this->notes=$value;return $this; }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return ['id'=>$this->id,
            'car_id'=>$this->car?->getId(),
            'service_id'=>$this->service?->getId(),
            'repair_date'=>$this->repairDate?->format('Y-m-d'),
            'status'=>$this->status,
            'price'=>$this->getPrice(),
            'notes'=>$this->notes,
            'car_plate'=>$this->car?->getPlate(),
            'service_name'=>$this->service?->getName()];
    }
}
