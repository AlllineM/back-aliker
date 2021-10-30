<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass="App\Repository\FactRepository")
 */
class Message
{
    /**
     * @ORM\Id()
     * @ORM\GeneratedValue()
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="text")
     */
    private $body;

    /**
     * @ORM\Column(type="datetime")
     */
    private $date_time;

    /**
     * @ORM\ManyToOne(targetEntity=UserAliker::class, inversedBy="messages")
     * @ORM\JoinColumn(nullable=false)
     */
    private $userFrom;

     /**
     * @ORM\ManyToOne(targetEntity=UserAliker::class, inversedBy="messages")
     * @ORM\JoinColumn(nullable=false)
     */
    private $userTo;


    public function __construct()
    {
        $this->reactions = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getBody(): ?string
    {
        return $this->body;
    }

    public function setBody(string $body): self
    {
        $this->body = $body;

        return $this;
    }

    public function getDateTime(): ?\DateTimeInterface
    {
        return $this->date_time;
    }

    public function setDateTime(\DateTimeInterface $date_time): self
    {
        $this->date_time = $date_time;

        return $this;
    }

    public function getUserFrom(): ?UserAliker
    {
        return $this->userFrom;
    }

    public function setUserFrom(?UserAliker $userFrom): self
    {
        $this->userFrom = $userFrom;

        return $this;
    }

    public function getUserTo(): ?UserAliker
    {
        return $this->userTo;
    }

    public function setUserTo(?UserAliker $userTo): self
    {
        $this->userTo = $userTo;

        return $this;
    }
}
