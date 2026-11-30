# UNIFAN Avaliações API

Entrega do TDE de Programação Backend 

É uma API para gerenciar avaliações de uma faculdade. Ela guarda os cursos, as disciplinas, as questões e as provas, e consegue gerar o PDF de uma prova pronta pra imprimir.

## Sobre a linguagem

Mantive o que a disciplina cobra que é o código orientado a objetos, padrão MVC, uma API REST com os códigos de resposta certos, e o projeto dividido em módulos, um para cada assunto usuário, curso, questão... 

## O que dá pra fazer

- **Usuários:** existem dois tipos, admin e autor. O admin cadastra, remove e reseta senha. Cada pessoa troca a própria senha.
- **Cursos e disciplinas:** só o admin mexe. Qualquer pessoa logada consulta.
- **Questões:** os autores criam, editam e removem as suas, abertas ou de múltipla escolha, só nas disciplinas em que estão ligados.
- **Avaliações:** o autor monta a prova, liga as questões e define o valor de cada uma. Tem listagem geral, por disciplina e por autor.
- **PDF:** o autor escolhe um modelo de prova (template) e baixa o PDF.

## Tecnologias

PHP 8.4, Laravel 13, login com token JWT, dompdf para os PDFs e SQLite como banco de dados.

## Como rodar

```bash
git clone <url-deste-repositorio>
cd tde-backend

composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret

touch database/database.sqlite
php artisan migrate --seed

php artisan serve
```

A API fica em `http://127.0.0.1:8000`. Os dados do banco ficam no arquivo `.env`, nada é escrito direto no código.

Usuários de teste, criados automaticamente:

| E-mail | Senha | Tipo |
|---|---|---|
| admin@unifan.com | 12345678 | admin |
| autor@unifan.com | 12345678 | autor |

## Como testar

O projeto não tem tela, só a API. Os testes ficam no arquivo `testes.http`, que roda com a extensão **REST Client** do VSCode:

1. Rode `php artisan serve`.
2. Abra o `testes.http` e clique em **Send Request** nos dois logins do começo.
3. O token passa sozinho para as outras requisições. O resultado esperado de cada teste está escrito no título dele.

Um teste usa o resultado do anterior. Por exemplo, o que gera o PDF precisa da avaliação, das questões e do template criados antes. Por isso comece pelos logins (1 e 2) e siga na ordem.

- O token do login vale 1 hora. Se aparecer **401**, rode os logins de novo.
- Os testes que dizem "esperado 403", "409" ou "422" dão erro de propósito, para mostrar que a API barra o que as regras proíbem.
- Os testes 23, 49 e 50 só funcionam na primeira vez, porque criam registros com nome único. Na segunda vez dão 422.
## Como funciona o PDF

Cada template é um modelo de prova em HTML, com o visual em um arquivo CSS separado:

- `resources/views/templates/` guarda o HTML, com espaços que são preenchidos com os dados da avaliação.
- `resources/css/pdf/` guarda o CSS.

O admin cadastra o template dando um nome e o nome do arquivo (por exemplo `prova_simples`). A API confere se o arquivo existe. Depois o autor pede o PDF com `GET /api/avaliacoes/{id}/pdf?template_id=1`. O PDF só sai se todas as questões da prova já estiverem ligadas a ela.

Já vêm dois modelos prontos: `prova_simples` e `prova_formal`.

## Rotas

Todas pedem o token (`Authorization: Bearer <token>`), menos o login. As listagens são paginadas (`?per_page=15`, no máximo 100).

**Login e usuários**

| Método | Rota | Quem pode |
|---|---|---|
| POST | `/api/login` | Qualquer pessoa |
| POST | `/api/logout` | Quem está logado |
| GET | `/api/me` | Quem está logado |
| GET | `/api/users` | Admin |
| POST | `/api/users` | Admin |
| PUT | `/api/users/{id}` | A própria pessoa |
| PATCH | `/api/users/{id}/senha` | A própria pessoa (informa a senha atual) |
| PATCH | `/api/users/{id}/reset-senha` | Admin |
| DELETE | `/api/users/{id}` | Admin |
| GET e PUT | `/api/users/{id}/cursos` | Admin |
| GET e PUT | `/api/users/{id}/disciplinas` | Admin |

**Cursos e disciplinas**

| Método | Rota | Quem pode |
|---|---|---|
| GET | `/api/cursos` | Quem está logado |
| POST, PUT, DELETE | `/api/cursos` e `/api/cursos/{id}` | Admin |
| GET | `/api/disciplinas` | Quem está logado |
| GET | `/api/cursos/{id}/disciplinas` | Quem está logado |
| POST, PUT, DELETE | `/api/disciplinas` e `/api/disciplinas/{id}` | Admin |

**Questões**

| Método | Rota | Quem pode |
|---|---|---|
| GET | `/api/disciplinas/{id}/questoes` | Admin ou quem está ligado à disciplina |
| POST | `/api/questoes` | Autor ligado à disciplina |
| PUT, DELETE | `/api/questoes/{id}` | O autor da questão ou o admin |

**Avaliações**

| Método | Rota | Quem pode |
|---|---|---|
| POST | `/api/avaliacoes` | Autor ligado à disciplina |
| GET, PUT, DELETE | `/api/avaliacoes/{id}` | O autor da avaliação ou o admin (o GET mostra as questões) |
| PUT, DELETE | `/api/avaliacoes/{id}/questoes` | O autor da avaliação ou o admin |
| GET | `/api/avaliacoes` | Admin |
| GET | `/api/disciplinas/{id}/avaliacoes` | Admin |
| GET | `/api/autores/{id}/avaliacoes` | Admin ou o próprio autor |
| GET | `/api/autores/{id}/disciplinas/{id}/avaliacoes` | Admin ou o próprio autor |
| GET | `/api/avaliacoes/{id}/pdf?template_id=` | O autor da avaliação |

**Templates**

| Método | Rota | Quem pode |
|---|---|---|
| GET | `/api/templates` | Quem está logado |
| POST, PUT, DELETE | `/api/templates` e `/api/templates/{id}` | Admin |

## O que a API responde

- **200, 201, 204:** deu certo (ok, criado, removido).
- **401:** faltou o token ou ele venceu.
- **403:** a pessoa não tem permissão pra aquilo.
- **404:** não achou o que foi pedido.
- **409:** conflito, por exemplo tentar remover algo que está em uso.
- **422:** os dados enviados estão errados.

## Regras importantes

- Não pode haver dois usuários com o mesmo e-mail.
- Um curso só é removido se não tiver disciplinas, avaliações nem usuários. Uma disciplina só é removida se não tiver questões, avaliações nem usuários.
- Só um autor ligado à disciplina cria questões e avaliações.
- Questão de múltipla escolha precisa ter exatamente uma opção correta, e a quantidade de opções tem que bater com a informada.
- Uma questão que já está em uma avaliação não pode ser apagada.
- Um usuário que tem questões ou avaliações não pode ser removido.
- Uma avaliação precisa ter exatamente a quantidade de questões abertas e de múltipla escolha que foi informada, e todas da mesma disciplina dela.

## Onde está cada coisa

```
app/Modules/
├── Auth/        login, logout e verificação de admin
├── User/        usuários, senhas e ligação com cursos e disciplinas
├── Curso/
├── Disciplina/
├── Questao/
├── Avaliacao/   avaliações, questões da avaliação, listagens e PDF
└── Template/
```

Dentro de cada módulo, `Controllers` recebem o pedido, `Services` regras de negócio, `Requests` conferem os dados e `Models` tabelas.

`routes/api.php` onde ta todas as rotas, `database/migrations/` as tabelas, `database_export.sql` script sql     com a estrutura e dados de exemplo e `testes.http` são os testes.