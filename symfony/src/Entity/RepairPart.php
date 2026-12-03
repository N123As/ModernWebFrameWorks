<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'repair_parts')]
#[ORM\UniqueConstraint(name: 'uniq_repair_part',columns: ['repair_id','part_id'])]
class RepairPart
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id=null;

    #[ORM\ManyToOne(targetEntity: Repair::class,fetch: 'EAGER')]
    #[ORM\JoinColumn(name: 'repair_id',nullable: false,onDelete: 'RESTRICT')]
    private ?Repair $repair=null;

    #[ORM\ManyToOne(targetEntity: Part::class,fetch: 'EAGER')]
    #[ORM\JoinColumn(name: 'part_id',nullable: false,onDelete: 'RESTRICT')]
    private ?Part $part=null;

    #[ORM\Column]
    private int $quantity=0;

    #[ORM\Column(type: 'decimal',precision: 10,scale: 2)]
    private string $price='0.00';

    /**
     * @return int|null
     */
    public function getId(): ?int { return $this->id; }
    /**
     * @return Repair|null
     */
    public function getRepair(): ?Repair { return $this->repair; }
    /**
     * @param Repair $value
     * @return self
     */
    public function setRepair(Repair $value): self { $this->repair=$value;return $this; }
    /**
     * @return Part|null
     */
    public function getPart(): ?Part { return $this->part; }
    /**
     * @param Part $value
     * @return self
     */
    public function setPart(Part $value): self { $this->part=$value;return $this; }
    /**
     * @return int
     */
    public function getQuantity(): int { return $this->quantity; }
    /**
     * @param int $value
     * @return self
     */
    public function setQuantity(int $value): self { $this->quantity=$value;return $this; }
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
     * @return array
     */
    public function toArray(): array
    {
        return ['id'=>$this->id,
            'repair_id'=>$this->repair?->getId(),
            'part_id'=>$this->part?->getId(),
            'quantity'=>$this->quantity,
            'price'=>$this->getPrice(),
            'part_name'=>$this->part?->getName(),
            'total'=>number_format((float)$this->price*$this->quantity,2,'.','')];
    }
}
