<?php

namespace App\Entity;

use App\Repository\CandidatRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints\NotNull;

#[ORM\Entity(repositoryClass: CandidatRepository::class)]
class Candidat extends User
{
  

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $dateDeNaissance = null;

    /**
     * @var Collection<int, Cv>
     */
    #[ORM\OneToMany(targetEntity: Cv::class, mappedBy: 'candidat')]
    private Collection $cvs;

    public function __construct()
    {
        parent::__construct();
        $this->cvs = new ArrayCollection();
    }

  

    public function getDateDeNaissance(): ?\DateTime
    {
        return $this->dateDeNaissance;
    }

    public function setDateDeNaissance(\DateTime $dateDeNaissance): static
    {
        $this->dateDeNaissance = $dateDeNaissance;

        return $this;
    }


   public function getRoles(): array
    {
        $roles = parent::getRoles();
        $roles[] = 'ROLE_CANDIDAT'; // Ajouter le rôle spécifique

        return array_unique($roles);
    }

   /**
    * @return Collection<int, Cv>
    */
   public function getCvs(): Collection
   {
       return $this->cvs;
   }

   public function addCv(Cv $cv): static
   {
       if (!$this->cvs->contains($cv)) {
           $this->cvs->add($cv);
           $cv->setCandidat($this);
       }

       return $this;
   }

   public function removeCv(Cv $cv): static
   {
       if ($this->cvs->removeElement($cv)) {
           // set the owning side to null (unless already changed)
           if ($cv->getCandidat() === $this) {
               $cv->setCandidat(null);
           }
       }

       return $this;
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
