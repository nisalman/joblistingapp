<?php
// src/Entity/Job.php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Job
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column(type:"integer")]
    private ?int $id = null;

    #[ORM\Column(type:"string", length:255)]
    private ?string $title = null;

    #[ORM\Column(type:"string", length:255)]
    private ?string $company = null;

    #[ORM\Column(type:"string", length:255)]
    private ?string $location = null;

    #[ORM\Column(type:"decimal", precision:10, scale:2)]
    private ?string $salary = null;

    #[ORM\Column(type:"text")]
    private ?string $description = null;

    #[ORM\Column(type:"datetime_immutable")]
    private ?\DateTimeImmutable $postedAt = null;

    // Getters and setters:

    public function getId(): ?int { return $this->id; }
    public function getTitle(): ?string { return $this->title; }
    public function setTitle(string $title): self { $this->title = $title; return $this; }

    public function getCompany(): ?string { return $this->company; }
    public function setCompany(string $company): self { $this->company = $company; return $this; }

    public function getLocation(): ?string { return $this->location; }
    public function setLocation(string $location): self { $this->location = $location; return $this; }

    public function getSalary(): ?string { return $this->salary; }
    public function setSalary(string $salary): self { $this->salary = $salary; return $this; }

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(string $description): self { $this->description = $description; return $this; }

    public function getPostedAt(): ?\DateTimeImmutable { return $this->postedAt; }
    public function setPostedAt(\DateTimeImmutable $postedAt): self { $this->postedAt = $postedAt; return $this; }
}
