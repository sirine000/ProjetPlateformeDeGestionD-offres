<?php
namespace App\Entity;

use App\Repository\ExperienceRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ExperienceRepository::class)]
class Experience
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nomEntreprisee = null;

    #[ORM\Column(length: 255)]
    private ?string $TitrePoste = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $DateDebut = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTime $dateFin = null;

    #[ORM\ManyToOne(inversedBy: 'experiences')]
    #[ORM\JoinColumn(name: 'id_cv', nullable: false)]
    private ?Cv $cv = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomEntreprisee(): ?string
    {
        return $this->nomEntreprisee;
    }

    public function setNomEntreprisee(string $nomEntreprisee): static
    {
        $this->nomEntreprisee = $nomEntreprisee;
        return $this;
    }

    public function getTitrePoste(): ?string
    {
        return $this->TitrePoste;
    }

    public function setTitrePoste(string $TitrePoste): static
    {
        $this->TitrePoste = $TitrePoste;
        return $this;
    }

    public function getDateDebut(): ?\DateTime
    {
        return $this->DateDebut;
    }

    public function setDateDebut(\DateTime $DateDebut): static
    {
        $this->DateDebut = $DateDebut;
        return $this;
    }

    public function getDateFin(): ?\DateTime
    {
        return $this->dateFin;
    }

    public function setDateFin(?\DateTime $dateFin): static
    {
        $this->dateFin = $dateFin;
        return $this;
    }

    public function getCv(): ?Cv
    {
        return $this->cv;
    }

    public function setCv(?Cv $cv): static
    {
        $this->cv = $cv;
        return $this;
    }
}