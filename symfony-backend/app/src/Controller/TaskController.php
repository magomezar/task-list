<?php

namespace App\Controller;

use App\Entity\Task;
use App\Repository\TaskRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use DateTime;

#[Route('/api/tasks')]
class TaskController extends AbstractController
{
    #[Route('', name: 'list_tasks', methods: ['GET'])]
    public function list(EntityManagerInterface $em): JsonResponse
    {
        $tasks = $em->getRepository(Task::class)->findAll();
        $data = array_map(fn($task) => [
            'id' => $task->getId(),
            'title' => $task->getTitle(),
            'completed' => $task->getCompleted(),
            'createdAt' => $task->getCreatedAt()?->format('Y-m-d H:i:s'),
            'priority' => $task->getPriority()
        ], $tasks);
        return $this->json($data);
    }

    #[Route('', name: 'create_task', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $params = json_decode($request->getContent(), true);
        $task = new Task();
        $task->setTitle($params['title'] ?? 'Untitled');
        $task->setCompleted($params['completed'] ?? false);
        $task->setCreatedAt(new DateTime());
        $task->setPriority($params['priority'] ?? null); 
        $em->persist($task);
        $em->flush();
        return $this->json([
            'id' => $task->getId(),
            'title' => $task->getTitle(),
            'completed' => $task->getCompleted(),
            'createdAt' => $task->getCreatedAt()?->format('Y-m-d H:i:s'),
            'priority' => $task->getPriority()
        ]);
    }

    #[Route('/{id}', name: 'delete_task', methods: ['DELETE'])]//No hace falta nada, solo borra por id
    public function delete($id, EntityManagerInterface $em): JsonResponse
    {
        $task = $em->getRepository(Task::class)->find($id);
        if (!$task) {
            return $this->json(['error' => 'Task not found'], 404);
        }
        $em->remove($task);
        $em->flush();
        return $this->json(['message' => 'Task deleted']);
    }

    #[Route('/{id}', name: 'update_task', methods: ['PUT'])]
    public function update($id, Request $request, EntityManagerInterface $em): JsonResponse
    {
        $task = $em->getRepository(Task::class)->find($id);
        if (!$task) {
            return $this->json(['error' => 'Task not found'], 404);
        }
        $params = json_decode($request->getContent(), true);
        if (isset($params['title'])) {
            $task->setTitle($params['title']);
        }
        if (isset($params['completed'])) {
            $task->setCompleted($params['completed']);
        }
        $em->flush();
        return $this->json([
            'id' => $task->getId(),
            'title' => $task->getTitle(),
            'completed' => $task->getCompleted(),
            'createdAt' => $task->getCreatedAt()?->format('Y-m-d H:i:s'),
            'priority' => $task->getPriority()
        ]);
    }

    #[Route('/complete_all', name: 'complete_all_tasks', methods: ['PATCH'])]
    public function completeAllTasks(EntityManagerInterface $em): JsonResponse
    {
        //Busca todas con findAll en lugar de una id
        $tasks = $em->getRepository(Task::class)->findAll();
        //Recorre las tareas para marcarlas como completadas
        foreach ($tasks as $task) {
            $task->setCompleted(true);
        }
        //Envia a base de datos las tareas con el cambio
        $em->flush();
        //Se devuelve la respuesta en json
        return $this->json(array_map(fn($task) => [
            'id' => $task->getId(),
            'title' => $task->getTitle(),
            'completed' => $task->getCompleted(),
            'createdAt' => $task->getCreatedAt()?->format('Y-m-d H:i:s'),
            'priority' => $task->getPriority()
        ], $tasks));
    }

    #[Route('/uncomplete_all', name: 'uncomplete_all_tasks', methods: ['PATCH'])]
    public function uncompleteAllTasks(EntityManagerInterface $em): JsonResponse
    {
        $tasks = $em->getRepository(Task::class)->findAll();
        foreach ($tasks as $task) {
            $task->setCompleted(false);
        }
        $em->flush();
        return $this->json(array_map(fn($task) => [
            'id' => $task->getId(),
            'title' => $task->getTitle(),
            'completed' => $task->getCompleted(),
            'createdAt' => $task->getCreatedAt()?->format('Y-m-d H:i:s'),
            'priority' => $task->getPriority()
        ], $tasks));
    }

    //Ruta tasks ordenadas
    #[Route('/ordered', name: 'ordered_tasks', methods: ['GET'])]
    //La funcion recibe el objeto de la solicitud y el repositorio
    public function getOrderedTasks(Request $request, TaskRepository $taskRepo): JsonResponse
    {
        //Busca order en la solicitud, buscando el parametro order con get en la query(URL), si no está asigna ASC
        $order = $request->query->get('order', 'ASC');
        //Llama a la función del repositorio pasando order como parámetro
        $tasks = $taskRepo->findTasksOrderedById($order);
        //Se devuelve la respuesta en json
        return $this->json(array_map(fn($task) => [
            'id' => $task->getId(),
            'title' => $task->getTitle(),
            'completed' => $task->getCompleted(),
            'createdAt' => $task->getCreatedAt()?->format('Y-m-d H:i:s'),
            'priority' => $task->getPriority()
        ], $tasks));
    }


}
