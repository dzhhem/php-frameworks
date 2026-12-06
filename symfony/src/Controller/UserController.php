<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api')]
final class UserController extends AbstractController
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    /**
     * @param int $id
     * @return JsonResponse
     */
    private function notFound(int $id): JsonResponse
    {
        return $this->json(['error' => "User with id $id not found"], Response::HTTP_NOT_FOUND);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('/users', name: 'get_users', methods: [Request::METHOD_GET])]
    #[IsGranted(User::ROLE_CLIENT)]
    public function getUsers(Request $request): JsonResponse
    {
        $users = $this->entityManager->getRepository(User::class)->findByQuery($request->query->all());

        return $this->json(['data' => $users], Response::HTTP_OK);
    }

    /**
     * @param int $id
     * @return JsonResponse
     */
    #[Route('/users/{id}', name: 'get_user_item', requirements: ['id' => '\d+'], methods: [Request::METHOD_GET])]
    #[IsGranted(User::ROLE_CLIENT)]
    public function getUserItem(int $id): JsonResponse
    {
        $user = $this->entityManager->getRepository(User::class)->find($id);
        if (!$user) {
            return $this->notFound($id);
        }

        return $this->json(['data' => $user], Response::HTTP_OK);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('/users', name: 'create_user', methods: [Request::METHOD_POST])]
    #[IsGranted(User::ROLE_ADMIN)]
    public function createUser(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];

        if (empty($data['name']) || empty($data['email']) || empty($data['password'])) {
            return $this->json(['error' => 'name, email and password are required'], Response::HTTP_BAD_REQUEST);
        }

        if ($this->entityManager->getRepository(User::class)->findOneBy(['email' => $data['email']])) {
            return $this->json(['error' => 'Email already exists'], Response::HTTP_CONFLICT);
        }

        $user = (new User())
            ->setName($data['name'])
            ->setEmail($data['email'])
            ->setPassword(password_hash($data['password'], PASSWORD_DEFAULT))
            ->setRoles($data['roles'] ?? []);

        $this->entityManager->persist($user);
        $this->entityManager->flush();

        return $this->json(['data' => $user], Response::HTTP_CREATED);
    }

    /**
     * @param int $id
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('/users/{id}', name: 'update_user', requirements: ['id' => '\d+'], methods: [Request::METHOD_PATCH])]
    #[IsGranted(User::ROLE_ADMIN)]
    public function updateUser(int $id, Request $request): JsonResponse
    {
        $user = $this->entityManager->getRepository(User::class)->find($id);
        if (!$user) {
            return $this->notFound($id);
        }

        $data = json_decode($request->getContent(), true) ?? [];

        if (isset($data['email']) && $data['email'] !== $user->getEmail()) {
            if ($this->entityManager->getRepository(User::class)->findOneBy(['email' => $data['email']])) {
                return $this->json(['error' => 'Email already exists'], Response::HTTP_CONFLICT);
            }
            $user->setEmail($data['email']);
        }
        if (isset($data['name'])) {
            $user->setName($data['name']);
        }
        if (isset($data['password'])) {
            $user->setPassword(password_hash($data['password'], PASSWORD_DEFAULT));
        }
        if (isset($data['roles'])) {
            $user->setRoles($data['roles']);
        }

        $this->entityManager->flush();

        return $this->json(['data' => $user], Response::HTTP_OK);
    }

    /**
     * @param int $id
     * @return JsonResponse
     */
    #[Route('/users/{id}', name: 'delete_user', requirements: ['id' => '\d+'], methods: [Request::METHOD_DELETE])]
    #[IsGranted(User::ROLE_ADMIN)]
    public function deleteUser(int $id): JsonResponse
    {
        $user = $this->entityManager->getRepository(User::class)->find($id);
        if (!$user) {
            return $this->notFound($id);
        }

        $this->entityManager->remove($user);
        $this->entityManager->flush();

        return $this->json(null, Response::HTTP_NO_CONTENT);
    }
}
