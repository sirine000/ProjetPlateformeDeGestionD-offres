<?php

namespace App\Entity;

use App\Repository\CvRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\HttpFoundation\File\UploadedFile;

#[ORM\Entity(repositoryClass: CvRepository::class)]
class Cv
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $photo = null;

    #[ORM\Column(length: 255)]
    private ?string $posteRerchercher = null;

    #[ORM\Column(length: 255)]
    private ?string $TypeEmploi = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $loisirs = null; // Assure-toi que cette propriété existe

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $adresse = null;

    #[ORM\Column(nullable: true)]
    private ?int $tel = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $langue = null;

    #[ORM\OneToMany(mappedBy: 'cv', targetEntity: Experience::class, cascade: ['persist', 'remove'])]
    private Collection $experiences;

    #[ORM\OneToMany(mappedBy: 'cv', targetEntity: Education::class, cascade: ['persist', 'remove'])]
    private Collection $educations;

    private ?UploadedFile $photoFile = null;

    #[ORM\Column(length: 255)]
    private ?string $descriptionPoste = null;

    #[ORM\ManyToOne(inversedBy: 'cvs')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Candidat $candidat = null;

    public function __construct()
    {
        $this->experiences = new ArrayCollection();
        $this->educations = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPhoto(): ?string
    {
        return $this->photo;
    }

    public function setPhoto(?string $photo): static
    {
        $this->photo = $photo;
        return $this;
    }

    public function getPhotoFile(): ?UploadedFile
    {
        return $this->photoFile;
    }

    public function setPhotoFile(?UploadedFile $photoFile = null): static
    {
        $this->photoFile = $photoFile;
        return $this;
    }

    public function getPosteRerchercher(): ?string
    {
        return $this->posteRerchercher;
    }

    public function setPosteRerchercher(string $posteRerchercher): static
    {
        $this->posteRerchercher = $posteRerchercher;
        return $this;
    }

    public function getTypeEmploi(): ?string
    {
        return $this->TypeEmploi;
    }

    public function setTypeEmploi(string $TypeEmploi): static
    {
        $this->TypeEmploi = $TypeEmploi;
        return $this;
    }

    public function getLoisirs(): ?string
    {
        return $this->loisirs;
    }

    public function setLoisirs(?string $loisirs): static
    {
        $this->loisirs = $loisirs;
        return $this;
    }

    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    public function setAdresse(?string $adresse): static
    {
        $this->adresse = $adresse;
        return $this;
    }

    public function getTel(): ?int
    {
        return $this->tel;
    }

    public function setTel(?int $tel): static
    {
        $this->tel = $tel;
        return $this;
    }

    public function getLangue(): ?string
    {
        return $this->langue;
    }

    public function setLangue(?string $langue): static
    {
        $this->langue = $langue;
        return $this;
    }

    public function getExperiences(): Collection
    {
        return $this->experiences;
    }

    public function addExperience(Experience $experience): static
    {
        if (!$this->experiences->contains($experience)) {
            $this->experiences->add($experience);
            $experience->setCv($this);
        }

        return $this;
    }

    public function removeExperience(Experience $experience): static
    {
        if ($this->experiences->removeElement($experience)) {
            if ($experience->getCv() === $this) {
                $experience->setCv(null);
            }
        }

        return $this;
    }

    public function getEducations(): Collection
    {
        return $this->educations;
    }

    public function addEducation(Education $education): static
    {
        if (!$this->educations->contains($education)) {
            $this->educations->add($education);
            $education->setCv($this);
        }

        return $this;
    }

    public function removeEducation(Education $education): static
    {
        if ($this->educations->removeElement($education)) {
            if ($education->getCv() === $this) {
                $education->setCv(null);
            }
        }

        return $this;
    }

    public function getDescriptionPoste(): ?string
    {
        return $this->descriptionPoste;
    }

    public function setDescriptionPoste(string $descriptionPoste): static
    {
        $this->descriptionPoste = $descriptionPoste;

        return $this;
    }

    public function getCandidat(): ?Candidat
    {
        return $this->candidat;
    }

    public function setCandidat(?Candidat $candidat): static
    {
        $this->candidat = $candidat;

        return $this;
    }


   public function isComplete(): bool
    {
        // Champs obligatoires de base
        $requiredFields = [
            'posteRerchercher' => $this->getPosteRerchercher(),
            'TypeEmploi' => $this->getTypeEmploi(),
            'descriptionPoste' => $this->getDescriptionPoste(),
            'adresse' => $this->getAdresse(),
            'tel' => $this->getTel(),
            'langue' => $this->getLangue(),
        ];

        // Vérifier les champs de base
        foreach ($requiredFields as $field => $value) {
            if (empty($value)) {
                return false;
            }
        }

        // Vérifier qu'il y a au moins une expérience
        if ($this->experiences->isEmpty()) {
            return false;
        }

        // Vérifier qu'il y a au moins une éducation
        if ($this->educations->isEmpty()) {
            return false;
        }

        // Vérifier que chaque expérience a les champs obligatoires
        foreach ($this->experiences as $experience) {
            if (empty($experience->getNomEntreprisee()) || 
                empty($experience->getTitrePoste()) || 
                empty($experience->getDateDebut())) {
                return false;
            }
        }

        // Vérifier que chaque éducation a les champs obligatoires
        foreach ($this->educations as $education) {
            if (empty($education->getSpecialite()) || 
                empty($education->getEcole()) || 
                empty($education->getDateDebut()) || 
                empty($education->getDiplome())) {
                return false;
            }
        }

        return true;
    }

    /**
     * Méthode pour obtenir l'email du candidat (via la relation)
     */
    public function getEmail(): ?string
    {
        return $this->candidat ? $this->candidat->getEmail() : null;
    }

    /**
     * Méthode pour obtenir le nom complet du candidat (via la relation)
     */
    public function getNomComplet(): ?string
    {
        return $this->candidat ? $this->candidat->getNomEtPrenom() : null;
    }
}