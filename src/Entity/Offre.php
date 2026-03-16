<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;
use App\Repository\OffreRepository;

#[ORM\Entity(repositoryClass: OffreRepository::class)]
class Offre
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nomOffre = null;

    #[ORM\Column(length: 255)]
    private ?string $adresse = null;

    #[ORM\Column]
    private ?int $nbrePoste = null;

    #[ORM\Column(length: 255)]
    private ?string $typeEmploi = null;

    #[ORM\Column]
    private ?int $experience = null;

    #[ORM\Column(length: 255)]
    private ?string $niveauEtude = null;

    #[ORM\Column]
    private ?int $renumeration = null;

    #[ORM\Column(length: 255)]
    private ?string $langue = null;

    #[ORM\Column(length: 255)]
    private ?string $genre = null;

    #[ORM\Column(length: 255)]
    private ?string $DescriptionPoste = null;

    #[ORM\Column(length: 255)]
    private ?string $exigence = null;

    #[ORM\Column(length: 255)]
    private ?string $typeContrat = null;

    #[ORM\Column]
    private ?int $tel = null;

    #[ORM\Column(length: 255)]
    private ?string $email = null;

       #[ORM\Column(length: 255, nullable: true)] // Ajoutez nullable: true
    private ?string $logo = null;

    #[ORM\Column(length: 255)]
    private ?string $Entreprise = null;

    #[ORM\Column(length: 255)]
    private ?string $DescripionEntreprise = null;

    #[ORM\ManyToOne(targetEntity: Recruteurs::class, inversedBy: 'offres')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Recruteurs $recruteur = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomOffre(): ?string
    {
        return $this->nomOffre;
    }

    public function setNomOffre(string $nomOffre): static
    {
        $this->nomOffre = $nomOffre;
        return $this;
    }

    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    public function setAdresse(string $adresse): static
    {
        $this->adresse = $adresse;
        return $this;
    }

    public function getNbrePoste(): ?int
    {
        return $this->nbrePoste;
    }

    public function setNbrePoste(int $nbrePoste): static
    {
        $this->nbrePoste = $nbrePoste;
        return $this;
    }

    public function getTypeEmploi(): ?string
    {
        return $this->typeEmploi;
    }

    public function setTypeEmploi(string $typeEmploi): static
    {
        $this->typeEmploi = $typeEmploi;
        return $this;
    }

    public function getExperience(): ?int
    {
        return $this->experience;
    }

    public function setExperience(int $experience): static
    {
        $this->experience = $experience;
        return $this;
    }

    public function getNiveauEtude(): ?string
    {
        return $this->niveauEtude;
    }

    public function setNiveauEtude(string $niveauEtude): static
    {
        $this->niveauEtude = $niveauEtude;
        return $this;
    }

    public function getRenumeration(): ?int
    {
        return $this->renumeration;
    }

    public function setRenumeration(int $renumeration): static
    {
        $this->renumeration = $renumeration;
        return $this;
    }

    public function getLangue(): ?string
    {
        return $this->langue;
    }

    public function setLangue(string $langue): static
    {
        $this->langue = $langue;
        return $this;
    }

    public function getGenre(): ?string
    {
        return $this->genre;
    }

    public function setGenre(string $genre): static
    {
        $this->genre = $genre;
        return $this;
    }

    public function getDescriptionPoste(): ?string
    {
        return $this->DescriptionPoste;
    }

    public function setDescriptionPoste(string $DescriptionPoste): static
    {
        $this->DescriptionPoste = $DescriptionPoste;
        return $this;
    }

    public function getExigence(): ?string
    {
        return $this->exigence;
    }

    public function setExigence(string $exigence): static
    {
        $this->exigence = $exigence;
        return $this;
    }

    public function getTypeContrat(): ?string
    {
        return $this->typeContrat;
    }

    public function setTypeContrat(string $typeContrat): static
    {
        $this->typeContrat = $typeContrat;
        return $this;
    }

    public function getTel(): ?int
    {
        return $this->tel;
    }

    public function setTel(int $tel): static
    {
        $this->tel = $tel;
        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;
        return $this;
    }

    public function setLogo(?string $logo): static
    {
        $this->logo = $logo;
        return $this;
    }

    public function getLogo(): ?string
    {
        return $this->logo;
    }

    public function getEntreprise(): ?string
    {
        return $this->Entreprise;
    }

    public function setEntreprise(string $Entreprise): static
    {
        $this->Entreprise = $Entreprise;
        return $this;
    }

    public function getDescripionEntreprise(): ?string
    {
        return $this->DescripionEntreprise;
    }

    public function setDescripionEntreprise(string $DescripionEntreprise): static
    {
        $this->DescripionEntreprise = $DescripionEntreprise;
        return $this;
    }

    public function getRecruteur(): ?Recruteurs
    {
        return $this->recruteur;
    }

    public function setRecruteur(?Recruteurs $recruteur): static
    {
        $this->recruteur = $recruteur;
        return $this;
    }


    // src/Entity/Offre.php

/**
 * @ORM\OneToMany(targetEntity=Meeting::class, mappedBy="offre")
 */
private $meetings;

public function __construct()
{
    $this->meetings = new ArrayCollection();
}

public function getMeetings(): Collection
{
    return $this->meetings;
}

public function addMeeting(Meeting $meeting): self
{
    if (!$this->meetings->contains($meeting)) {
        $this->meetings[] = $meeting;
        $meeting->setOffre($this);
    }
    return $this;
}

public function removeMeeting(Meeting $meeting): self
{
    if ($this->meetings->removeElement($meeting)) {
        if ($meeting->getOffre() === $this) {
            $meeting->setOffre(null);
        }
    }
    return $this;
}
}