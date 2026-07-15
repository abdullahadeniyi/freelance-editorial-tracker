<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Projects Controller
 *
 * Exposes a small JSON REST API consumed by the React frontend:
 *   GET    /projects.json          index, supports ?status= and ?client_id= filters
 *   GET    /projects/{id}.json     view
 *   POST   /projects.json          add
 *   PUT    /projects/{id}.json     edit
 *   DELETE /projects/{id}.json     delete
 */
class ProjectsController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->Authentication?->allowUnauthenticated(['index', 'view']);
    }

    public function index()
    {
        $query = $this->Projects->find()
            ->contain(['Clients'])
            ->orderBy(['Projects.due_date' => 'ASC']);

        if ($status = $this->request->getQuery('status')) {
            $query->where(['Projects.status' => $status]);
        }
        if ($clientId = $this->request->getQuery('client_id')) {
            $query->where(['Projects.client_id' => $clientId]);
        }

        $projects = $query->all();
        $this->set(compact('projects'));
        $this->viewBuilder()->setOption('serialize', ['projects']);
    }

    public function view(string $id)
    {
        $project = $this->Projects->get($id, contain: ['Clients']);
        $this->set(compact('project'));
        $this->viewBuilder()->setOption('serialize', ['project']);
    }

    public function add()
    {
        $this->request->allowMethod(['post']);
        $project = $this->Projects->newEmptyEntity();
        $project = $this->Projects->patchEntity($project, $this->request->getData());

        if ($this->Projects->save($project)) {
            $this->response = $this->response->withStatus(201);
            $this->set(compact('project'));
            $this->viewBuilder()->setOption('serialize', ['project']);
            return;
        }

        $this->response = $this->response->withStatus(422);
        $this->set('errors', $project->getErrors());
        $this->viewBuilder()->setOption('serialize', ['errors']);
    }

    public function edit(string $id)
    {
        $this->request->allowMethod(['put', 'patch']);
        $project = $this->Projects->get($id);
        $project = $this->Projects->patchEntity($project, $this->request->getData());

        if ($this->Projects->save($project)) {
            $this->set(compact('project'));
            $this->viewBuilder()->setOption('serialize', ['project']);
            return;
        }

        $this->response = $this->response->withStatus(422);
        $this->set('errors', $project->getErrors());
        $this->viewBuilder()->setOption('serialize', ['errors']);
    }

    public function delete(string $id)
    {
        $this->request->allowMethod(['delete']);
        $project = $this->Projects->get($id);
        $this->Projects->delete($project);
        $this->response = $this->response->withStatus(204);
        return $this->response;
    }
}
