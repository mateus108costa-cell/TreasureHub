# TreasureHub

Loja de antiguidades em Yii2 (template advanced): front-office, back-office e API REST.

## Instalação (XAMPP)

1. Colocar o projeto em `C:\xampp\htdocs\TreasureHub`.
2. `composer install`
3. `php init` (ambiente Development).
4. Em `common/config/main-local.php`, pôr a ligação à base de dados: `mysql:host=localhost;dbname=Treasurehub`.
5. Importar o ficheiro `treasurehub.sql` (phpMyAdmin > Importar). Não está no repositório: pedir a quem gere o projeto. Atenção: substitui as tabelas que já existam na base de dados `Treasurehub`.
6. Ligar o Apache e o MySQL.

## Endereços

- Front-office: http://localhost/TreasureHub/frontend/web/
- Back-office: http://localhost/TreasureHub/backend/web/
- API: http://localhost/TreasureHub/backend/web/api/

## Contas de teste

| Username | Password | Role |
|---|---|---|
| th_admin | Th-Admin-8905 | admin |
| th_avaliador | Th-Avaliador-2362 | avaliador |
| th_colecionador | Th-Colecionador-1650 | colecionador |

O back-office aceita o `admin` e o `th_avaliador` (artigos, avaliações e consulta de categorias).

Depois de um `git pull`, correr `php yii migrate` para criar as permissões.

## API

Autenticação HTTP Basic (username e password), exceto no registo.

| Método | Endereço | O que faz |
|---|---|---|
| POST | `users/registo` | Cria conta (`username`, `email`, `password`) |
| GET | `users/perfil` | Dados do utilizador autenticado |
| PUT | `users/perfil` | Altera o próprio `username` e/ou `email`. Depois de mudar o username, os pedidos seguintes usam o novo |
| GET | `artigos`, `artigos/{id}`, `artigos/disponiveis`, `artigos/{id}/imagens` | Artigos |
| GET | `categorias`, `categorias/{id}/artigos` | Categorias |
| GET, POST | `encomendas`, `encomendas/{id}/linhas` | Encomendas (POST: `morada_envio`, `metodo_pagamento`, `linhas[]` com `artigo_id` e `quantidade`) |
| GET, POST | `avaliacoes` | Avaliações (POST: `artigo_id`, `mensagem_utilizador`, `valor_sugerido`) |
| DELETE | `avaliacoes/{id}` | Apaga uma avaliação própria, se estiver `pendente` ou `recusado` |

### A partir do telemóvel

`localhost` no telemóvel é o próprio telemóvel. Usar o IP do PC na mesma rede Wi-Fi (ver com `ipconfig`), por exemplo `http://192.168.1.10/TreasureHub/backend/web/api/`. A firewall do Windows tem de deixar passar o Apache.

### Mosquitto

O servidor publica em `127.0.0.1:1883` os canais `INSERT_ARTIGO`, `UPDATE_ARTIGO`, `DELETE_ARTIGO` e `ENCOMENDA_{user_id}`. Sem o Mosquitto ligado o resto funciona na mesma. Para a app no telemóvel subscrever os canais, o Mosquitto tem de aceitar ligações da rede (por defeito só aceita do próprio PC).

## Testes (Codeception)

Os testes usam uma base de dados à parte, `yii2advanced_test`, para não mexer nos dados reais. Antes da primeira execução, criá-la no phpMyAdmin com a mesma estrutura da `Treasurehub` (Exportar > só estrutura) e copiar os dados das tabelas `auth_rule`, `auth_item`, `auth_item_child` e `migration`.

```
vendor\bin\codecept build
vendor\bin\codecept run -c common
vendor\bin\codecept run -c backend
vendor\bin\codecept run -c frontend
```

- `common/tests/Unit/Models/ArtigoTest.php`: três testes unitários ao modelo `Artigo`.
- `backend/tests/Functional/ArtigoCest.php`: teste funcional da criação de um artigo.

Os testes da página `site/contact` precisam da extensão `gd` do PHP (em `C:\xampp\php\php.ini`, `extension=gd`).
