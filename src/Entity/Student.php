<?php
declare(strict_types=1);
namespace App\Entity;

/**
 * Manage the students information
 *
 * This uses encapsulation for students to get and set.
 *
 * @author Diaz
 * @since 2026-05-07
 */
class Student{
    private int $id;
    private string $name;
    private string $email;

    public function __construct(int $id, string $name, string $email) {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
    }

    public function getId(): int {
        return $this->id;
    }

    public function getName(): string {
        return $this->name;
    }

    public function getEmail(): string {
        return $this->email;
    }

    public function set_ID(int $id): void {
        $this->id = $id;
    }
    public function setName(string $name): void {
        $this->name = $name;
    }
    public function setEmail(string $email): void {
        $this->email = $email;
    }
}
?>