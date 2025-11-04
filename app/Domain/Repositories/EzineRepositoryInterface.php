<?php

namespace App\Domain\Repositories;

interface EzineRepositoryInterface
{
    public function create($params);

    public function findEzineById($id);

    public function findLinkById($id);

    public function getAll($perPage = 10);

    public function update($id, $data);

	public function findWithLinks($id);

	public function findUnsent();

	public function updateSended($id, $sended);

    public function getSent($days = 2);
}

