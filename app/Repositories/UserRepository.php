<?php

namespace App\Repositories;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UserRepository
{
    public function all(): array
    {
        return $this->load();
    }

    public function find(string $id): ?array
    {
        foreach ($this->load() as $user) {
            if ($user['id'] === $id) {
                return $user;
            }
        }

        return null;
    }

    public function findByLogin(string $login): ?array
    {
        foreach ($this->load() as $user) {
            if ($user['login'] === $login) {
                return $user;
            }
        }

        return null;
    }

    public function create(array $data): array
    {
        $users = $this->load();

        $user = [
            'id' => Str::uuid()->toString(),
            'nom' => $data['nom'],
            'prenom' => $data['prenom'],
            'login' => $data['login'],
            'password' => bcrypt($data['password']),
        ];

        $users[] = $user;
        $this->save($users);

        return $user;
    }

    public function update(string $id, array $data): ?array
    {
        $users = $this->load();
        $updated = null;

        foreach ($users as $index => $user) {
            if ($user['id'] === $id) {
                $users[$index]['nom'] = $data['nom'];
                $users[$index]['prenom'] = $data['prenom'];
                $users[$index]['login'] = $data['login'];
                $updated = $users[$index];
                break;
            }
        }

        if ($updated === null) {
            return null;
        }

        $this->save($users);

        return $updated;
    }

    private function save(array $users): void
    {
        Storage::put('users.json', json_encode($users, JSON_PRETTY_PRINT));
    }

    private function load(): array
    {
        if (! Storage::exists('users.json')) {
            return [];
        }

        $content = Storage::get('users.json');

        if ($content === '' || $content === null) {
            return [];
        }

        $users = json_decode($content, true);

        return is_array($users) ? $users : [];
    }
}
