<?php

namespace App\Entity;

use App\Repository\WishListItemRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: WishListItemRepository::class)]
#[ORM\HasLifecycleCallbacks]
class WishListItem
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $CreatedAt = null;

    #[ORM\ManyToOne(inversedBy: 'wishListItems')]
    private ?User $user = null;

    
    #[ORM\ManyToOne(inversedBy: 'wishListItems')]
    private ?Game $game = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->CreatedAt;
    }

    public function setCreatedAt(\DateTimeImmutable $CreatedAt): static
    {
        $this->CreatedAt = $CreatedAt;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getGame(): ?Game
    {
        return $this->game;
    }

    public function setGame(?Game $game): static
    {
        $this->game = $game;

        return $this;
    }
    #[ORM\PrePersist]
    public function setCreatedAtValue(): static
    {
        $this->CreatedAt = new \DateTimeImmutable();


        return $this;
    }

}
