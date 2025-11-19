<?php

interface UserFinderInterface
{
    public function findById(int $id);
    public function findByLogin(string $login);

}