# Sistema de Cadastro de Imóveis com CakePHP e PostgreSQL

Este projeto é um sistema simples de cadastro de imóveis e pessoas, desenvolvido com o framework CakePHP 4 e banco de dados PostgreSQL. Ele permite registrar imóveis com informações de identificação, status de ocupação e vincular um ou mais imóveis a proprietários (pessoas).

## Funcionalidades

- Cadastro de Imóveis (nome, endereço, descrição, ocupado, proprietário)
- Cadastro de Pessoas (nome, telefone, email)
- Vínculo de Imóveis a Pessoas
- Listagem, visualização, edição e exclusão de Imóveis e Pessoas

## Pré-requisitos

Para rodar este projeto, você precisará ter instalado:

- **PHP 8.1+**
- **Composer**
- **PostgreSQL 10+**
- Extensão `php-pgsql` para PHP

## Configuração e Execução

Siga os passos abaixo para configurar e executar a aplicação:

### 1. Clone o Repositório (ou descompacte o arquivo)

Se você recebeu o projeto como um arquivo zip, descompacte-o em um diretório de sua preferência. Se for um repositório Git, clone-o:

```bash
git clone <URL_DO_REPOSITORIO>
cd cadastro_imoveis_app
```

### 2. Configuração do Banco de Dados PostgreSQL

Crie um usuário e um banco de dados no PostgreSQL. Substitua `manus_user` e `manus_pass` pelas suas credenciais desejadas, e `cadastro_imoveis` pelo nome do seu banco de dados.

```bash
sudo -u postgres psql -c "CREATE USER manus_user WITH PASSWORD \'manus_pass\';"
sudo -u postgres psql -c "CREATE DATABASE cadastro_imoveis OWNER manus_user;"
```

Em seguida, conecte-se ao banco de dados e crie as tabelas `pessoas` e `imoveis`:

```bash
sudo -u postgres psql -d cadastro_imoveis -c "
CREATE TABLE pessoas (
    id SERIAL PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    telefone VARCHAR(20),
    email VARCHAR(255),
    criado TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    modificado TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE imoveis (
    id SERIAL PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    endereco TEXT NOT NULL,
    descricao TEXT,
    ocupado BOOLEAN DEFAULT FALSE,
    pessoa_id INTEGER REFERENCES pessoas(id) ON DELETE SET NULL,
    criado TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    modificado TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
"
```

Conceda permissões ao usuário `manus_user` nas tabelas e sequências:

```bash
sudo -u postgres psql -d cadastro_imoveis -c "GRANT ALL PRIVILEGES ON ALL TABLES IN SCHEMA public TO manus_user; GRANT ALL PRIVILEGES ON ALL SEQUENCES IN SCHEMA public TO manus_user;"
```

### 3. Instalação das Dependências do PHP

Navegue até o diretório raiz do projeto (`cadastro_imoveis_app`) e instale as dependências do Composer:

```bash
cd /home/ubuntu/cadastro_imoveis_app
composer install
```

### 4. Configuração do CakePHP

O arquivo de configuração do banco de dados já foi ajustado para usar o PostgreSQL com as credenciais `manus_user` e `manus_pass` e o banco `cadastro_imoveis`. Você pode verificar em `config/app_local.php`:

```php
// ...
    \'Datasources\' => [
        \'default\' => [
            \'className\' => \'Cake\\Database\\Connection\',
            \'driver\' => \'Cake\\Database\\Driver\\Postgres\',
            \'host\' => \'localhost\',
            \'port\' => 5432,
            \'username\' => \'manus_user\',
            \'password\' => \'manus_pass\',
            \'database\' => \'cadastro_imoveis\',
            \'url\' => env(\'DATABASE_URL\', null),
        ],
// ...
```

### 5. Executar o Servidor de Desenvolvimento

Dentro do diretório `cadastro_imoveis_app`, inicie o servidor embutido do PHP:

```bash
bin/cake server -H 0.0.0.0 -p 8765
```

### 6. Acessar a Aplicação

A aplicação estará acessível no seu navegador através do endereço público exposto: `https://8765-i4mu8femkvt16sfxkvvjj-6a37d91b.us2.manus.computer`

Você será redirecionado automaticamente para a lista de imóveis. Use os links de navegação para gerenciar Pessoas e Imóveis.

## Estrutura do Projeto

- `src/Model/Table/`: Contém os Models `ImoveisTable.php` e `PessoasTable.php`.
- `src/Model/Entity/`: Contém as Entidades `Imovei.php` e `Pessoa.php`.
- `src/Controller/`: Contém os Controllers `ImoveisController.php` e `PessoasController.php`.
- `templates/Imoveis/`: Contém as Views para Imóveis (index, add, edit, view).
- `templates/Pessoas/`: Contém as Views para Pessoas (index, add, edit, view).
- `templates/layout/default.php`: Layout principal da aplicação com navegação e estilos customizados.
- `config/app_local.php`: Configurações do banco de dados.
- `config/routes.php`: Definição das rotas, com a rota raiz apontando para a lista de imóveis.

---

**Desenvolvido por:** Manus AI
**Data:** 15 de Maio de 2026
