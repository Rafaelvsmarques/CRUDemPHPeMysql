<?php
declare(strict_types=1);
function escape(string|int|null $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function valid_id(mixed $value): int {
    $id = filter_var($value, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
    if ($id === false) throw new InvalidArgumentException('Identificador inválido.');
    return $id;
}
function csrf_valid(mixed $candidate, string $expected): bool {
    return is_string($candidate) && hash_equals($expected, $candidate);
}
function validated_user(array $input, bool $creating): array {
    $nome = trim(is_string($input['nome'] ?? null) ? $input['nome'] : '');
    $email = trim(is_string($input['email'] ?? null) ? $input['email'] : '');
    $senha = is_string($input['senha'] ?? null) ? $input['senha'] : '';
    $data = is_string($input['data_nasc'] ?? null) ? $input['data_nasc'] : '';
    if ($nome === '' || strlen($nome)>120 || strlen($email)>254 || !filter_var($email,FILTER_VALIDATE_EMAIL)) {
        throw new InvalidArgumentException('Informe nome e e-mail válidos.');
    }
    if (($creating || $senha !== '') && (strlen($senha)<12 || strlen($senha)>72)) {
        throw new InvalidArgumentException('Use uma senha fictícia de 12 a 72 caracteres.');
    }
    if ($data !== '') {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $data);
        if (!$date || $date->format('Y-m-d') !== $data || $date > new DateTimeImmutable('today')) {
            throw new InvalidArgumentException('Data inválida.');
        }
    }
    return [$nome, $email, $senha === '' ? null : password_hash($senha, PASSWORD_DEFAULT), $data === '' ? null : $data];
}
