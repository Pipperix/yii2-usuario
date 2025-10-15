<?php

namespace pcrt\User\Traits;

trait AuthClientUserIdTrait
{
    /**
     * @see \pcrt\User\Contracts\AuthClientInterface::getUserId()
     */
    public function getUserId()
    {
        return $this->getUserAttributes()['id'] ?? null;
    }
}
