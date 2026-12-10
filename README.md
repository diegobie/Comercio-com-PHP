<div align="center">

# DILUSO · Loja Virtual de Roupas

### E-commerce em PHP com arquitetura MVC, MySQL e painel administrativo


</div>

---

## Sobre o projeto

A **DILUSO** é uma loja virtual de roupas femininas desenvolvida em **PHP puro**, seguindo o padrão **MVC** (Model-View-Controller). Os clientes navegam pelo catálogo, filtram por categoria, veem os detalhes de cada peça e fazem pedidos. Já a administração conta com um **painel próprio** para gerenciar os produtos.

## Funcionalidades

### Para clientes

- **Cadastro e login** com senha criptografada
- **Catálogo de produtos** organizado por categorias (blusas, calças, vestidos, saias e shorts)
- **Filtro por categoria**, pelo menu de categorias ou pela barra de busca
- **Página de detalhes** de cada peça, com formulário para finalizar a compra
- **Meus pedidos**: o cliente acompanha as solicitações feitas e pode **cancelar** as pendentes
- Produtos sem estoque são sinalizados e não podem ser pedidos

### Para administradores

- **Meus produtos**: grade com todos os produtos cadastrados
- **Cadastrar produto**
- **Editar produto**
- **Excluir produto**, com proteção: peças que já têm pedidos não podem ser removidas (a recomendação é zerar o estoque)
- O admin é levado direto ao painel após o login

## Segurança e boas práticas

| Recurso | Como foi feito |
|---|---|
| Senhas | `password_hash()` e `password_verify()` |
| SQL Injection | Consultas com **prepared statements** (PDO) em todos os models |
| XSS | Saídas escapadas com `htmlspecialchars()` |
| Sessão | `session_regenerate_id()` no login e destruição completa no logout |
| Controle de acesso | `exigirLogin()` e `exigirAdmin()` na classe base dos controllers |
| Validação | Dados do formulário validados no servidor (campos vazios, tamanho, preço e estoque numéricos) |
| Integridade do estoque | **Transações** com `SELECT ... FOR UPDATE` ao criar ou cancelar pedidos |
| Cancelamento | O model confere o dono do pedido, impedindo cancelar pedidos de terceiros |

### Controle de estoque

Ao fazer um pedido, o sistema, dentro de **uma única transação**, confere o estoque, baixa a quantidade e registra o pedido. Se algo falhar, nada é gravado. Ao **cancelar**, as peças voltam automaticamente para o estoque.

## Estrutura do projeto

```
Comercio-com-PHP/
├── 📁 config/
│   └── conexao.php                    # Conexão com o banco via PDO
├── 📁 controller/
│   ├── Controller.php                 # Classe base (render, redirecionar, permissões)
│   ├── AuthController.php             # Login, cadastro e logout
│   ├── ProdutosController.php         # Listagem, filtro e detalhes
│   ├── SolicitacaoController.php      # Criar, listar e cancelar pedidos
│   └── AdminProdutosController.php    # CRUD de produtos (admin)
├── 📁 model/
│   ├── Model.php                      # Classe base (guarda o PDO)
│   ├── UsuarioModel.php               # Autenticação e registro
│   ├── ProdutosModel.php              # Consultas de produtos
│   └── SolicitacaoModel.php           # Pedidos e estoque (transações)
├── 📁 view/
│   ├── header.php / footer.php        # Layout da loja
│   ├── produtos_view.php              # Catálogo
│   ├── detalhes_view.php              # Detalhes do produto
│   ├── solicitacoes_view.php          # Meus pedidos
│   ├── login_view.php / cadastro_view.php
│   ├── admin_header.php               # Layout do painel
│   ├── admin_produtos_view.php        # "Meus produtos"
│   └── admin_form_view.php            # Cadastrar / editar produto
├── 📁 css/                            # style.css e admin.css
├── 📁 img/                            # Fotos dos produtos e ícones
├── 📁 database/
│   └── comercio_com_php.sql           # Estrutura e dados de exemplo
└── index.php                          # Front controller (roteador)
```


## Banco de dados

Três tabelas relacionadas:

```
┌──────────────┐        ┌──────────────┐        ┌──────────────┐
│   usuarios   │ 1    N │   pedidos    │ N    1 │    roupas    │
│──────────────│◄───────│──────────────│───────►│──────────────│
│ id           │        │ id           │        │ id           │
│ perfil       │        │ usuario_id   │        │ nome         │
│ nome         │        │ item_id      │        │ categoria    │
│ email (únic) │        │ quantidade   │        │ valor        │
│ senha (hash) │        │ valor_unit.  │        │ estoque      │
└──────────────┘        │ valor_total  │        │ descricao    │
                        │ data_solic.  │        │ imagem       │
                        │ status       │        └──────────────┘
                        └──────────────┘
```

- `usuarios.perfil`: `comum` ou `admin`
- `pedidos.status`: `pendente` ou `cancelada`

O script `database/comercio_com_php.sql` cria as tabelas e insere **3 usuários de teste**, **16 produtos** e **3 pedidos** de exemplo.

## Como executar localmente

### Pré-requisitos

- **PHP 8.0+** (o código usa tipos de união como `int|false|null`)
- **MySQL** ou **MariaDB**
- Servidor local, como **XAMPP**, **MAMP** ou **Laragon**

### Passo a passo

**1.** Coloque a pasta do projeto no diretório do servidor (`htdocs` no XAMPP).

**2.** Crie o banco e importe o script:

```sql
CREATE DATABASE comercio_com_php CHARACTER SET utf8mb4;
USE comercio_com_php;
SOURCE database/comercio_com_php.sql;
```

**3.** Edite o arquivo `config/conexao.php` com os dados do **seu** MySQL local:

```php
$host     = 'localhost';
$port     = 3306;                    // XAMPP: 3306 | MAMP: 8889
$dbname   = 'comercio_com_php';
$username = 'root';
$password = '';                      // XAMPP: vazia | MAMP: 'root'
```

**4.** Inicie o Apache e o MySQL e acesse:

```
http://localhost/Comercio-com-PHP/
```

### Usuários de teste

| Perfil | E-mail | Senha |
|---|---|---|
| 👑 Administrador | `ana@teste.com` | `12345678` |
| 🙋 Cliente | `bruno@teste.com` | `12345678` |
| 🙋 Cliente | `diego@teste.com` | `12345678` |

## Tecnologias

- **PHP** (orientado a objetos, PDO)
- **MySQL / MariaDB**
- **Bootstrap 5.3** e **Bootstrap Icons** (via CDN)
- **HTML5** e **CSS3**


<div align="center">

</div>
