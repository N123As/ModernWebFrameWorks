<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'parts')]
#[ORM\UniqueConstraint(name: 'uniq_parts_code',columns: ['code'])]
class Part
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id=null;

    #[ORM\Column(length: 100)]
    private string $name='';

    #[ORM\Column(length: 40)]
    private string $code='';

    #[ORM\Column(type: 'decimal',precision: 10,scale: 2)]
    private string $price='0.00';

    #[ORM\Column]
    private int $stock=0;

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
    public function getCode(): string { return $this->code; }
    /**
     * @param string $value
     * @return self
     */
    public function setCode(string $value): self { $this->code=$value;return $this; }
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
    public function getStock(): int { return $this->stock; }
    /**
     * @param int $value
     * @return self
     */
    public function setStock(int $value): self { $this->stock=$value;return $this; }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return ['id'=>$this->id,
            'name'=>$this->name,
            'code'=>$this->code,
            'price'=>$this->getPrice(),
            'stock'=>$this->stock];
    }
}
