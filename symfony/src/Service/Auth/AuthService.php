<?php

namespace App\Service\Auth;

use App\Entity\User\User;
use App\Repository\User\UserRepository;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AuthService
{

    /**
     * @var UserRepository
     */
    private UserRepository $userRepository;

    /**
     * @var UserPasswordHasherInterface
     */
    private UserPasswordHasherInterface $passwordHasher;

    /**
     * @param UserRepository $userRepository
     * @param UserPasswordHasherInterface $passwordHasher
     */
    public function __construct(UserRepository $userRepository, UserPasswordHasherInterface $passwordHasher)
    {
        $this->userRepository = $userRepository;
        $this->passwordHasher = $passwordHasher;
    }

    /**
     * @param array $data
     * @return User
     */
    public function registration(array $data): User
    {
        if (!isset($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            throw new BadRequestHttpException();
        }

        if (!isset($data['password']) || !is_string($data['password'])) {
            throw new BadRequestHttpException();
        }

        $this->checkIfUserExist($data['email']);

        $user = $this->createUserObject($data);

        $hashedPassword = $this->passwordHasher->hashPassword($user, $data['password']);

        $user->setPassword($hashedPassword);

        $this->userRepository->save($user);

        return $user;
    }

    /**
     * @param string $email
     * @return User
     */
    private function checkIfUserExist(string $email): User
    {
        /** @var User $user */
        $user = $this->userRepository->findOneBy(['email' => $email]);

        if ($user instanceof User) {
            throw new BadRequestHttpException('This email is already registered');
        }

        return $user;
    }

    /**
     * @param array $data
     * @return User
     */
    private function createUserObject(array $data): User
    {
        $user = new User();

        $user->setEmail($data['email']);
        $user->setRoles([User::ROLE_USER]);

        return $user;
    }

}