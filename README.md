# API REST para E-commerce de Produtos (WordPress)

Esta é uma API REST completa construída como um tema para o WordPress. Ela permite gerenciar usuários, produtos (com upload de imagens) e transações de compra e venda, seguindo uma arquitetura moderna Model-Controller.


## Requisitos do Projeto

### Requisitos Funcionais (RF)
*Descrevem **o que** o sistema deve fazer.*

#### RF - Autenticação e Usuários
- **RF01:** O sistema deve permitir que um visitante se cadastre como um novo usuário, fornecendo nome, e-mail, senha e dados de endereço.
- **RF02:** O sistema deve validar se um e-mail já está em uso durante o cadastro, impedindo a criação de contas duplicadas.
- **RF03:** O sistema deve permitir que um usuário registrado faça login utilizando seu nome de usuário (ou e-mail) e senha.
- **RF04:** O sistema deve gerar um token de autenticação (JWT) para o usuário após um login bem-sucedido.
- **RF05:** Um usuário autenticado deve poder visualizar seus próprios dados cadastrais.
- **RF06:** Um usuário autenticado deve poder atualizar seus próprios dados cadastrais, incluindo nome, e-mail, senha e endereço.
- **RF07:** O sistema não deve permitir que um usuário visualize ou edite os dados de outro usuário.

#### RF - Gerenciamento de Produtos
- **RF08:** Um usuário autenticado deve poder cadastrar um novo produto para venda.
- **RF09:** O cadastro de um produto deve incluir nome, preço, descrição e uma ou mais fotos.
- **RF10:** O sistema deve permitir que qualquer pessoa (autenticada ou não) visualize a lista de produtos disponíveis para venda.
- **RF11:** A listagem de produtos deve ser paginada, permitindo que o cliente requisite páginas e limites de itens específicos.
- **RF12:** A listagem de produtos deve permitir a busca por um termo no nome do produto.
- **RF13:** A listagem de produtos deve permitir a filtragem por vendedor.
- **RF14:** O sistema deve permitir que qualquer pessoa visualize os detalhes completos de um único produto, incluindo suas fotos.
- **RF15:** Um usuário autenticado deve poder deletar um produto que ele mesmo cadastrou.
- **RF16:** O sistema deve impedir que um usuário delete um produto que não lhe pertence.
- **RF17:** Ao deletar um produto, o sistema deve também apagar as imagens associadas a ele.

#### RF - Transações (Compra e Venda)
- **RF18:** Um usuário autenticado (comprador) deve poder realizar a compra de um produto de outro usuário (vendedor).
- **RF19:** O sistema deve registrar os detalhes da transação, incluindo quem comprou, quem vendeu, o produto e o endereço de entrega.
- **RF20:** O sistema deve impedir a compra de um produto que já foi marcado como "vendido".
- **RF21:** Ao registrar uma nova transação, o sistema deve automaticamente atualizar o status do produto correspondente para "vendido".
- **RF22:** Um usuário autenticado deve poder visualizar o histórico de suas próprias compras.
- **RF23:** Um usuário autenticado deve poder visualizar o histórico de suas próprias vendas.

---

### Requisitos Não Funcionais (RNF)
*Descrevem **como** o sistema deve ser e suas restrições.*

#### RNF - Arquitetura e Tecnologia
- **RNF01:** O sistema deve ser desenvolvido como um tema para a plataforma WordPress.
- **RNF02:** Toda a lógica de negócio e exposição de dados deve ser feita através de uma API REST.
- **RNF03:** O código do lado do servidor deve seguir os princípios de Programação Orientada a Objetos (OOP).
- **RNF04:** O código deve ser estruturado no padrão Model-Controller para garantir a separação de responsabilidades entre a lógica de negócio (Model) e o gerenciamento das requisições (Controller).

#### RNF - Segurança
- **RNF05:** O acesso a rotas sensíveis (criação de conteúdo, visualização de dados privados, etc.) deve ser protegido e exigir um token de autenticação JWT válido.
- **RNF06:** O token de autenticação deve ter um tempo de expiração definido (atualmente 30 minutos) para aumentar a segurança.
- **RNF07:** Todas as entradas de dados provenientes do cliente devem ser sanitizadas no servidor para prevenir ataques como XSS (Cross-Site Scripting) e Injeção de SQL.

#### RNF - Usabilidade e Padrões da API
- **RNF08:** A comunicação entre cliente e servidor deve ser feita através do formato JSON.
- **RNF09:** As rotas da API devem seguir os padrões RESTful, utilizando os verbos HTTP (`GET`, `POST`, `PUT`, `DELETE`) de forma semântica.
- **RNF10:** As rotas e os nomes dos campos no JSON devem ser padronizados em inglês para facilitar a integração e a manutenção.
- **RNF11:** Para endpoints de listagem, a API deve fornecer no cabeçalho da resposta o número total de itens (`X-Total-Count`) para facilitar a construção de interfaces de paginação no cliente.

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


