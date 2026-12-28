<?php

declare(strict_types=1);


// Name: Jonathan Kwaku Boye Yonnison
// Student ID: 22475512 
// Question: 4 - Abstraction   
interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
