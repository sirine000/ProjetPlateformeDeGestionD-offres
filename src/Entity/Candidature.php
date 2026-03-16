<?php

namespace App\Entity;

use App\Repository\CandidatureRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
#[ORM\Entity(repositoryClass: CandidatureRepository::class)]
#[ORM\UniqueConstraint(fields: ['candidat', 'offre'])]
class Candidature
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Candidat::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?Candidat $candidat = null;

    #[ORM\ManyToOne(targetEntity: Offre::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?Offre $offre = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $lettreDeMotivation = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $cheminPdf = null;

#[ORM\Column(length: 50, options: ["default" => "en_attente"])]
private string $status = 'en_attente';

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $reponseRecruteur = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTime $dateCandidature = null;

    // Liste des statuts possibles pour le champ status
    public const STATUSES = [
        'EN_ATTENTE' => 'en_attente',
        'ACCEPTEE' => 'acceptee',
        'REFUSEE' => 'refusée',
        
    ];

    public function __construct()
    {
        $this->dateCandidature = new \DateTime();
        $this->status = self::STATUSES['EN_ATTENTE'];
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getOffre(): ?Offre
    {
        return $this->offre;
    }

    public function setOffre(?Offre $offre): static
    {
        $this->offre = $offre;
        return $this;
    }

    public function getLettreDeMotivation(): ?string
    {
        return $this->lettreDeMotivation;
    }

    public function setLettreDeMotivation(?string $lettreDeMotivation): static
    {
        $this->lettreDeMotivation = $lettreDeMotivation;
        return $this;
    }

    public function getCheminPdf(): ?string
    {
        return $this->cheminPdf;
    }

    public function setCheminPdf(?string $cheminPdf): static
    {
        $this->cheminPdf = $cheminPdf;
        return $this;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): static
    {
        if (!in_array($status, self::STATUSES, true)) {
            throw new \InvalidArgumentException("Statut invalide : $status");
        }
        $this->status = $status;
        return $this;
    }

    public function getReponseRecruteur(): ?string
    {
        return $this->reponseRecruteur;
    }

    public function setReponseRecruteur(?string $reponseRecruteur): static
    {
        $this->reponseRecruteur = $reponseRecruteur;
        return $this;
    }

    public function getDateCandidature(): ?\DateTime
    {
        return $this->dateCandidature;
    }

    public function setDateCandidature(\DateTime $dateCandidature): static
    {
        $this->dateCandidature = $dateCandidature;
        return $this;
    }



}