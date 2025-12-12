<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: "App\Repository\ExportReportRepository")]
#[ORM\Table(name: "export_reports")]
class ExportReport
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: "integer")]
    private ?int $id = null;

    #[ORM\Column(type: "string", length: 255)]
    private string $name;

    #[ORM\Column(type: "datetime_immutable")]
    private \DateTimeImmutable $exportedAt;

    #[ORM\Column(type: "string", length: 255)]
    private string $username;

    #[ORM\Column(type: "string", length: 255)]
    private string $localeName;

    public function getId(): ?int { return $this->id; }

    public function getName(): string { return $this->name; }
    public function setName(string $name): self { $this->name = $name; return $this; }

    public function getExportedAt(): \DateTimeImmutable { return $this->exportedAt; }
    public function setExportedAt(\DateTimeImmutable $exportedAt): self { $this->exportedAt = $exportedAt; return $this; }

    public function getUsername(): string { return $this->username; }
    public function setUsername(string $username): self { $this->username = $username; return $this; }

    public function getLocaleName(): string { return $this->localeName; }
    public function setLocaleName(string $localeName): self { $this->localeName = $localeName; return $this; }
}
