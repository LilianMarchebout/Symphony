<?php

namespace App\Entity;

use App\Repository\ProduitMagasinRepository;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Table(name: 'ts_produits_magasins')]
#[ORM\UniqueConstraint(columns: ['id_produit', 'id_magasin'])]
#[ORM\Entity(repositoryClass: ProduitMagasinRepository::class)]
class ProduitMagasin
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(nullable: true)]
    private ?int $quantite = null;

    #[ORM\Column(name: 'prix_unitaire', nullable: true)]
    private ?float $prixUnitaire = null;

    #[ORM\ManyToOne(targetEntity: Produit::class, inversedBy: 'produitMagasins')]
    #[ORM\JoinColumn(name: 'id_produit', nullable: false)]
    private ?Produit $produit = null;

    #[ORM\ManyToOne(targetEntity: Magasin::class, inversedBy: 'produitMagasins')]
    #[ORM\JoinColumn(name: 'id_magasin', nullable: false)]
    private ?Magasin $magasin = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getQuantite(): ?int
    {
        return $this->quantite;
    }

    public function setQuantite(?int $quantite): static
    {
        $this->quantite = $quantite;

        return $this;
    }

    public function getPrixUnitaire(): ?float
    {
        return $this->prixUnitaire;
    }

    public function setPrixUnitaire(?float $prixUnitaire): static
    {
        $this->prixUnitaire = $prixUnitaire;

        return $this;
    }

    public function getProduit(): ?Produit
    {
        return $this->produit;
    }

    public function setProduit(?Produit $produit): static
    {
        $this->produit = $produit;

        return $this;
    }

    public function getMagasin(): ?Magasin
    {
        return $this->magasin;
    }

    public function setMagasin(?Magasin $magasin): static
    {
        $this->magasin = $magasin;

        return $this;
    }
}
