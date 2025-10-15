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
use pcrt\User\Model\Token;
use pcrt\User\Model\User;
use pcrt\User\Query\TokenQuery;

class AccountConfirmationService implements ServiceInterface
{
    protected $model;
    protected $code;
    protected $tokenQuery;
    protected $userConfirmationService;

    public function __construct(
        $code,
        User $model,
        UserConfirmationService $userConfirmationService,
        TokenQuery $tokenQuery
    ) {
        $this->code = $code;
        $this->model = $model;
        $this->userConfirmationService = $userConfirmationService;
        $this->tokenQuery = $tokenQuery;
    }

    public function run()
    {
        $token = $this->tokenQuery
            ->whereUserId($this->model->id)
            ->whereCode($this->code)
            ->whereIsConfirmationType()
            ->one();

        if ($token instanceof Token && !$token->getIsExpired()) {
            $token->delete();

            return $this->userConfirmationService->run();
        }

        return false;
    }
}
