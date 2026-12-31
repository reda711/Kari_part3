<?php

declare(strict_types=1);
// - Name must contain between 2 and 40 characters.
// - Telephone must contain exactly 10 digits.
// - Telephone must start with 06.
// - Invalid values must throw InvalidArgumentException.
class Client
{
    public function __construct(
        private string $nom,
        private string $prenom,
        private string $telephone,
        private ?int $id = null,
        private ?string $ville = null,
        private ?string $email = null,
        private ?string $obtentionPermisDate = null
    ) {
        $this->nom = trim($nom);
        $length = mb_strlen($this->nom);
        if ($length < 2 || $length > 40) {
            throw new InvalidArgumentException('Name must be between 2 and 40 chars');
        }
        if (!preg_match('/^06[0-9]{8}$/D', $telephone)) {
            throw new InvalidArgumentException('Enter a valid phone number starting with 06');
        }
    }

    public function nomComplet(): string
    {
        return "$this->prenom $this->nom";
    }
    public function getNom(): string
    {
        return $this->nom;
    }
    public function getPrenom(): string
    {
        return $this->prenom;
    }
    public function getTelephone(): string
    {
        return $this->telephone;
    }
    public function getId(): ?int
    {

        return $this->id;
    }
    public function getVille(): ?string
    {

        return $this->ville;
    }
    public function getEmail(): ?string
    {

        return $this->email;
    }
    public function getObtentionPermisDate(): ?string
    {
        return $this->obtentionPermisDate;
    }
}
