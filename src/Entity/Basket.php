<?php

namespace App\Entity;

use App\Repository\BasketRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: BasketRepository::class)]
class Basket
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;


    /**
     * @var Collection<int, Product>
     */
    #[ORM\ManyToMany(targetEntity: Product::class)]
    private Collection $product;

    #[ORM\Column]
    private bool $active = true;

    #[ORM\OneToOne(mappedBy: 'basket', cascade: ['persist', 'remove'])]
    private ?Order $clientOrder = null;

    public function __construct()
    {
        $this->product = new ArrayCollection();
        $this->active = true;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @return Collection<int, Product>
     */
    public function getProducts(): Collection
    {
        return $this->product;
    }

    public function addProduct(Product $product): static
    {
        if (!$this->product->contains($product)) {
            $this->product->add($product);
        }

        return $this;
    }
    /**
     * Summary of addProducts
     * @param array<Product> $products
     * @return Basket
     */
    public function addProducts(array $products): static
    {
        foreach ($products as $product) {
            if (!$this->product->contains($product)) {
                $this->product->add($product);
            }
        }

        return $this;
    }

    public function removeProduct(Product $product): static
    {
        $this->product->removeElement($product);

        return $this;
    }

    public function isActive(): ?bool
    {
        return $this->active;
    }

    public function setActive(bool $active): static
    {
        $this->active = $active;

        return $this;
    }

    public function getClientOrder(): ?Order
    {
        return $this->clientOrder;
    }

    public function setClientOrder(?Order $clientOrder): static
    {
        // unset the owning side of the relation if necessary
        if ($clientOrder === null && $this->clientOrder !== null) {
            $this->clientOrder->setBasket(null);
        }

        // set the owning side of the relation if necessary
        if ($clientOrder !== null && $clientOrder->getBasket() !== $this) {
            $clientOrder->setBasket($this);
        }

        $this->clientOrder = $clientOrder;

        return $this;
    }
}
