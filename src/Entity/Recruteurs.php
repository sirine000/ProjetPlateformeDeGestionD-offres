<?php

namespace App\Entity;

use App\Repository\RecruteursRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RecruteursRepository::class)]
class Recruteurs extends User
{
    #[ORM\Column(length: 255)]
    private ?string $NomEntreprise = null;

    #[ORM\Column(length: 255)]
    private ?string $Adresse = null;

    #[ORM\Column(length: 255)]
    private ?string $DescriptionEntreprise = null;

    #[ORM\Column(length: 255)]
    private ?string $LogoEntreprise = null;

    #[ORM\OneToMany(targetEntity: Offre::class, mappedBy: 'recruteur')]
    private Collection $offres;

    public function __construct()
    {
        parent::__construct();
        $this->offres = new ArrayCollection();
    }

    public function getNomEntreprise(): ?string
    {
        return $this->NomEntreprise;
    }

    public function setNomEntreprise(string $NomEntreprise): static
    {
        $this->NomEntreprise = $NomEntreprise;
        return $this;
    }

    public function getAdresse(): ?string
    {
        return $this->Adresse;
    }

    public function setAdresse(string $Adresse): static
    {
        $this->Adresse = $Adresse;
        return $this;
    }

    public function getDescriptionEntreprise(): ?string
    {
        return $this->DescriptionEntreprise;
    }

    public function setDescriptionEntreprise(string $DescriptionEntreprise): static
    {
        $this->DescriptionEntreprise = $DescriptionEntreprise;
        return $this;
    }

    public function getLogoEntreprise(): ?string
    {
        return $this->LogoEntreprise;
    }

    public function setLogoEntreprise(string $LogoEntreprise): static
    {
        $this->LogoEntreprise = $LogoEntreprise;
        return $this;
    }

    /**
     * @return Collection<int, Offre>
     */
    public function getOffres(): Collection
    {
        return $this->offres;
    }

    public function addOffre(Offre $offre): static
    {
        if (!$this->offres->contains($offre)) {
            $this->offres->add($offre);
            $offre->setRecruteur($this);
        }
        return $this;
    }

    public function removeOffre(Offre $offre): static
    {
        if ($this->offres->removeElement($offre)) {
            // set the owning side to null (unless already changed)
            if ($offre->getRecruteur() === $this) {
                $offre->setRecruteur(null);
            }
        }
        return $this;
    }

    public function getRoles(): array
    {
        $roles = parent::getRoles();
        $roles[] = 'ROLE_RECRUTEUR'; // Ajouter le rôle spécifique
        return array_unique($roles);
    }




    #[ORM\Column(length: 255, nullable: true)]
private ?string $resetToken = null;

#[ORM\Column(nullable: true)]
private ?\DateTimeImmutable $resetTokenExpiresAt = null;

// Getters et setters
public function getResetToken(): ?string
{
    return $this->resetToken;
}

public function setResetToken(?string $resetToken): static
{
    $this->resetToken = $resetToken;
    return $this;
}

public function getResetTokenExpiresAt(): ?\DateTimeImmutable
{
    return $this->resetTokenExpiresAt;
}

public function setResetTokenExpiresAt(?\DateTimeImmutable $resetTokenExpiresAt): static
{
    $this->resetTokenExpiresAt = $resetTokenExpiresAt;
    return $this;
}
}