<?php
declare(strict_types=1);
require __DIR__.'/../helpers.php';
function check(bool $condition, string $label): void {
    if (!$condition) throw new RuntimeException('Falhou: '.$label);
    echo "OK: $label\n";
}
function rejects(callable $action, string $label): void {
    try { $action(); } catch (InvalidArgumentException $e) { check(true,$label); return; }
    throw new RuntimeException('Não rejeitou: '.$label);
}
$sample=['nome'=>'Teste','email'=>'demo@example.test','senha'=>'senha-ficticia-123','data_nasc'=>'2000-01-01'];
[$name,$email,$hash,$date]=validated_user($sample,true);
check($name==='Teste' && $email==='demo@example.test' && $date==='2000-01-01' && password_verify($sample['senha'],$hash),'hash de senha e dados válidos');
check(validated_user([...$sample,'senha'=>''],false)[2]===null,'edição sem trocar senha');
rejects(fn()=>validated_user([...$sample,'email'=>'invalido'],true),'e-mail inválido');
rejects(fn()=>validated_user([...$sample,'data_nasc'=>'2000-02-30'],true),'data inválida');
rejects(fn()=>validated_user([...$sample,'senha'=>'curta'],true),'senha curta');
rejects(fn()=>valid_id('1 OR 1=1'),'ID não numérico');
check(csrf_valid('secret','secret') && !csrf_valid('different','secret'),'CSRF');
check(escape('<script>')==='&lt;script&gt;','escape HTML');
