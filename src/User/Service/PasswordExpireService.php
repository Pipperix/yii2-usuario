<?php

/*
 * This file is part of the 2amigos/yii2-usuario project.
 *
 * (c) 2amigOS! <http://2amigos.us/>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

namespace pcrt\User\Service;

use pcrt\User\Contracts\ServiceInterface;
use pcrt\User\Model\User;

class PasswordExpireService implements ServiceInterface
{
    protected $model;

    public function __construct(User $model)
    {
        $this->model = $model;
    }

    public function run()
    {
        $this->model->updateAttributes([
            'password_changed_at' => null,
        ]);
        return true;
    }
}
