<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

class ProductDto
{
    #[Assert\NotBlank()]
    public string $name = '';
    public string $description = '';
    #[Assert\NotNull()]
    public ?int $price = null;

}