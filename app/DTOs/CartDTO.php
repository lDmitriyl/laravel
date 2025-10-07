<?php

namespace App\DTOs;

class CartDTO
{
        public function __construct(
            protected string $name,
            protected string $phone,
            protected null|string $email,
            protected null|string $address,
            protected null|string $comment,
            protected $status = 1,
        )
        {
        }

        public static function fromArray(array $data): self
        {
            return new self(
                name: $data['name'],
                phone: $data['phone'],
                email: $data['email'],
                address: $data['address'],
                comment: $data['comment'],
            );
        }

    public function toArray(): array
    {
        return [
                'name'=> $this->name,
                'phone'=> $this->phone,
                'email'=> $this->email,
                'address'=> $this->address,
                'comment'=> $this->comment,
                'status'=> $this->status,
        ];
    }
}
