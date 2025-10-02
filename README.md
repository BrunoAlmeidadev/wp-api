# API REST para E-commerce de Produtos (WordPress)

Esta é uma API REST completa construída como um tema para o WordPress. Ela permite gerenciar usuários, produtos (com upload de imagens) e transações de compra e venda, seguindo uma arquitetura moderna Model-Controller.

## Pré-requisitos

* Uma instalação limpa do WordPress.
* Acesso ao servidor para modificar arquivos (`wp-config.php` e `.htaccess`).
* Uma ferramenta de teste de API, como o [Postman](https://www.postman.com/downloads/).

## Instalação e Configuração

Siga estes 4 passos para configurar o ambiente e começar a testar a API.

### 1. Instalar o Tema
- Navegue até a pasta de temas da sua instalação WordPress (`/wp-content/themes/`).
- Crie uma nova pasta para o tema (ex: `api`).
- Clone ou copie todos os arquivos deste projeto para dentro dessa nova pasta.

### 2. Ativar o Tema
- Acesse o painel de administração do seu WordPress.
- Vá para **Aparência > Temas**.
- Encontre o tema que você acabou de adicionar e clique em **Ativar**.

### 3. Instalar o Plugin de Autenticação
Esta API utiliza JSON Web Tokens (JWT) para autenticação.
- No painel do WordPress, vá para **Plugins > Adicionar Novo**.
- Pesquise por **"JWT Authentication for WP-API"**.
- Instale e ative o plugin.

### 4. Configurar o Plugin JWT
Para o plugin funcionar corretamente, são necessárias duas configurações manuais:

**A. Edite o arquivo `wp-config.php`:**
Abra o arquivo `wp-config.php` na raiz do seu WordPress e adicione as seguintes linhas antes de `/* That's all, stop editing! */`:

```php
define('JWT_AUTH_SECRET_KEY', 'coloque-sua-chave-secreta-e-unica-aqui');
define('JWT_AUTH_CORS', true);



Substitua 'coloque-sua-chave-secreta-e-unica-aqui' por uma frase longa e aleatória. Você pode usar este gerador online para criar uma chave segura.


Importante: Após qualquer alteração, vá em Configurações > Links Permanentes no painel do WordPress e clique em Salvar alterações para garantir que as rotas da API sejam registradas corretamente.



Testando a API (Fluxo Recomendado)
Para testar a API de forma lógica, siga este fluxo:

Obtenha um Token: Faça login com um usuário para obter um token de acesso.

Crie Usuários: Crie pelo menos dois usuários (um vendedor e um comprador) para simular o ambiente.

Crie Produtos: Faça login como o vendedor e crie um ou mais produtos.

Liste/Busque Produtos: Verifique se os produtos criados aparecem na listagem pública.

Crie uma Transação: Faça login como o comprador e "compre" um produto do vendedor.

Liste as Transações: Verifique o histórico de compras do comprador e de vendas do vendedor.

Delete Produtos: Faça login como o vendedor e delete um dos produtos.


Documentação dos Endpoints
URL Base: http://seu-site.com/wp-json

Autenticação
Obter Token de Acesso
Método: POST

URL: /jwt-auth/v1/token

Autenticação: Não

Descrição: Envie o nome de usuário e a senha de um usuário registrado para receber um token de autenticação JWT. Este token deve ser incluído em todas as requisições autenticadas.

Corpo da Requisição (JSON):

JSON

{
  "username": "seu_usuario",
  "password": "sua_senha"
}

Exemplo de Resposta (200 OK):

JSON

{
  "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
  "user_email": "usuario@email.com",
  "user_nicename": "seu_usuario",
  "user_display_name": "Nome do Usuário"
}

Usuários (/api/user)
Criar um Novo Usuário
Método: POST

URL: /api/user

Autenticação: Não

Corpo da Requisição (JSON):

JSON

{
  "email": "novo.usuario@exemplo.com",
  "password": "senhaForte123",
  "name": "Novo Usuário",
  "street": "Rua Exemplo",
  "zipcode": "12345-678",
  "number": "100",
  "neighborhood": "Bairro Exemplo",
  "city": "Cidade",
  "state": "UF"
}
Exemplo de Resposta (200 OK): O objeto do usuário recém-criado.


Obter Dados do Usuário Logado
Método: GET

URL: /api/user

Autenticação: Sim (Bearer Token)

Exemplo de Resposta (200 OK):

JSON

{
  "id": 1,
  "name": "Nome do Usuário",
  "email": "usuario@email.com",
  "street": "Rua Exemplo",
  ...
}



Atualizar Dados do Usuário Logado
Método: PUT

URL: /api/user

Autenticação: Sim (Bearer Token)

Descrição: Envie apenas os campos que deseja atualizar.

Corpo da Requisição (JSON):

JSON

{
  "name": "Nome Atualizado",
  "street": "Nova Rua"
}
Exemplo de Resposta (200 OK): O objeto do usuário com os dados atualizados.




Produtos (/api/product)
Criar um Novo Produto
Método: POST

URL: /api/product

Autenticação: Sim (Bearer Token)

Descrição: A requisição deve ser do tipo form-data para permitir o upload de imagens.

Corpo da Requisição (form-data):

nome (Texto): Nome do Produto

preco (Texto): 99.99

descricao (Texto): Descrição detalhada do produto.

img (Arquivo): Selecione um arquivo de imagem.

Exemplo de Resposta (200 OK): O objeto do produto recém-criado, incluindo um array photos com as URLs das imagens.



Listar Produtos
Método: GET

URL: /api/product

Autenticação: Não

Parâmetros de Query:

_page (Número): Página da listagem (ex: 1).

_limit (Número): Quantidade de itens por página (ex: 10).

q (Texto): Termo de busca para o nome do produto.

usuario_id (Texto): Filtra por produtos de um usuário específico (usar o user_login).

Exemplo de Resposta (200 OK): Um array de objetos de produto. O cabeçalho X-Total-Count contém o número total de itens.



Obter um Produto Específico
Método: GET

URL: /api/product/{slug}

Autenticação: Não

Parâmetros de URL:

slug (Texto): O slug do produto (ex: notebook-gamer-pro).

Exemplo de Resposta (200 OK): O objeto completo do produto solicitado.



Deletar um Produto
Método: DELETE

URL: /api/product/{slug}

Autenticação: Sim (Bearer Token do dono do produto).

Exemplo de Resposta (200 OK): O objeto do post que foi deletado.




Transações (/api/transaction)
Criar uma Nova Transação (Comprar)
Método: POST

URL: /api/transaction

Autenticação: Sim (Bearer Token do comprador).

Corpo da Requisição (JSON):

JSON

{
  "buyer_id": "login_do_comprador",
  "seller_id": "login_do_vendedor",
  "address": {
    "cep": "12345-678",
    "rua": "Rua de Entrega",
    ...
  },
  "product": {
    "id": "slug-do-produto",
    "name": "Nome do Produto",
    ...
  }
}
Exemplo de Resposta (200 OK): O objeto da transação recém-criada.



Listar Transações do Usuário Logado
Método: GET

URL: /api/transaction

Autenticação: Sim (Bearer Token)

Parâmetros de Query:

type (Texto): buyer_id para listar compras (padrão) ou seller_id para listar vendas.

Exemplo de Resposta (200 OK): Um array com as transações (compras ou vendas) do usuário.


