# PetMeet

> Plataforma web que conecta ONGs de resgate de animais a pessoas interessadas em adotar.

Projeto de Curricularização da Extensão — 4º semestre de Análise e Desenvolvimento de Sistemas (ADS)  
**Disciplina:** Eletiva I - Programação Web  
**Professor:** Me. Leonardo José de Lima Ferrucci  
**Instituição:** Fatec - Araraquara

---

## Integrantes do grupo

| Nome | GitHub |
|---|---|
| Artur Rabello | [Artur-Rabello](https://github.com/Artur-Rabello) |
| Luis Fernando | [luis-f-rios](https://github.com/luis-f-rios) |
| Miguel Angelo | [miguel336826](https://github.com/miguel336826) |
| Rafael Spaziani | [Rafaspaziani](https://github.com/Rafaspaziani) |

---

## Sobre o projeto

Muitas ONGs resgatam e cuidam de animais, mas encontram dificuldades para divulgá-los e aproximá-los de pessoas interessadas em adoção.

O **PetMeet** busca facilitar essa conexão. Por meio da plataforma, as ONGs podem cadastrar e gerenciar animais disponíveis para adoção, enquanto os usuários podem visualizar os animais, enviar pedidos de adoção e acompanhar suas solicitações.

O sistema também conta com um perfil administrativo, responsável pelo gerenciamento das ONGs e pela visualização dos registros da plataforma.

---

## Funcionalidades

- Página inicial com listagem dos animais cadastrados, exibindo foto, nome, espécie, raça, descrição, ONG responsável e situação.
- Cadastro, login e logout de usuários.
- Cadastro de ONGs realizado pelo administrador.
- Cadastro de animais pelas ONGs, com envio de imagens.
- Edição dos dados dos animais pelas respectivas ONGs, incluindo substituição da imagem.
- Solicitação de adoção com envio de mensagem pelo usuário.
- Página **"Meus pedidos"**, para acompanhar as solicitações e seus respectivos status.
- Página para as ONGs visualizarem os pedidos de adoção recebidos.
- Possibilidade de aceitar ou recusar pedidos de adoção pelas ONGs.
- Atualização automática da situação do animal após a resposta da ONG.
- Recusa automática dos demais pedidos pendentes quando um animal é adotado.
- Relatórios administrativos de animais, ONGs, usuários e pedidos de adoção.
- Ordenação crescente e decrescente dos registros nos relatórios administrativos.
- Exclusão de animais e das respectivas imagens pelo administrador.
- Exclusão de registros por meio dos relatórios administrativos.
- Menus e permissões definidos conforme o nível de acesso do usuário.
- Cabeçalho e rodapé reutilizados nas páginas do sistema.

---

## Níveis de acesso

O sistema possui três níveis de acesso:

| Nível | Perfil | Permissões |
|---|---|---|
| 1 | Administrador | Cadastrar ONGs, visualizar os relatórios administrativos e gerenciar registros. |
| 2 | ONG | Cadastrar e editar seus próprios animais, visualizar pedidos de adoção recebidos e aceitar ou recusar solicitações. |
| 3 | Usuário comum | Criar conta, visualizar animais, solicitar adoção e acompanhar seus pedidos. |

---

## Tecnologias utilizadas

- **PHP 8+** — desenvolvimento back-end, utilizando programação procedural, sem Programação Orientada a Objetos.
- **MySQL / MariaDB** — gerenciamento do banco de dados.
- **HTML5 e CSS3** — estruturação e estilização das páginas.
- **Bootstrap 5.3** — componentes e recursos de interface, carregados via CDN.
- **Git e GitHub** — versionamento e armazenamento do código-fonte.

---

## Segurança

O projeto utiliza alguns mecanismos para proteger os dados e as operações do sistema:

- **Hash de senhas:** utilização de SHA-256 com salt derivado do login do usuário.
- **Prepared Statements:** utilização de consultas preparadas com `mysqli` para reduzir o risco de SQL Injection.
- **Prevenção contra XSS:** utilização de `htmlspecialchars()` na exibição de dados.
- **Validação de imagens:** verificação do arquivo enviado, aceitando JPG, PNG e WEBP, com tamanho máximo de 2 MB.
- **Nome aleatório para imagens:** os arquivos enviados recebem nomes gerados aleatoriamente.
- **Controle de acesso:** verificação de sessão e nível de usuário nas páginas restritas.

> Observação: os mecanismos de segurança implementados atendem aos requisitos acadêmicos do projeto, mas não substituem uma revisão de segurança antes de utilizar o sistema em produção.

---

## Estrutura de pastas

```text
.
├── auth/        # Verificação de sessão e nível de acesso
├── config/      # Configurações e conexão com o banco de dados
├── css/         # Arquivos de estilo
├── includes/    # Cabeçalho e rodapé reutilizáveis
├── pages/       # Páginas do sistema
├── sql/         # Scripts de criação do banco e dados de teste
├── submit/      # Consultas e processamento dos formulários
└── uploads/     # Imagens enviadas pelos usuários
    └── animais/ # Imagens dos animais cadastrados
```

---

## Banco de dados

**Nome do banco:** `db_adocao`

O banco de dados possui as seguintes tabelas principais:

| Tabela | Descrição |
|---|---|
| `usuario` | Armazena administradores, ONGs e usuários comuns, diferenciados pela coluna `nivel_usuario`. |
| `animal` | Armazena os animais cadastrados pelas ONGs. |
| `adocao` | Armazena os pedidos de adoção realizados pelos usuários. |

**Diagrama do banco de dados:**

Adicione a imagem do diagrama em `docs/Diagrama_Banco.pdf` e mantenha a referência abaixo:

![Diagrama do banco de dados](docs/Diagrama_Banco.pdf)

---

## Instalação

### Requisitos

- Servidor local com Apache.
- PHP 8 ou superior.
- MySQL ou MariaDB.
- Navegador com acesso à internet, pois o Bootstrap e as fontes são carregados via CDN.

É possível utilizar XAMPP, WAMP, Laragon ou uma instalação equivalente dos serviços.

### Passo a passo

**1. Baixe o projeto**

```bash
git clone https://github.com/luis-f-rios/fatec-web-petmeet.git
```

Ou baixe o arquivo `.zip` do repositório e extraia seu conteúdo.

**2. Coloque a pasta no servidor local**

Copie a pasta do projeto para o diretório utilizado pelo Apache.

Exemplos:

- **Windows (XAMPP):** `C:\xampp\htdocs\fatec-web-petmeet`
- **Linux (XAMPP):** `/opt/lampp/htdocs/fatec-web-petmeet`

**3. Inicie os serviços**

Inicie o Apache e o MySQL/MariaDB pelo painel do XAMPP ou pelo gerenciador de serviços utilizado no seu sistema.

**4. Crie o banco de dados**

1. Acesse `http://localhost/phpmyadmin`.
2. Abra a aba **Importar**.
3. Selecione o arquivo `sql/banco.sql`.
4. Clique em **Importar**.

> **Atenção:** o script recria o banco `db_adocao` do zero, utilizando `DROP DATABASE IF EXISTS`. Isso significa que uma nova importação apagará os dados existentes nesse banco e criará novamente as tabelas e o administrador inicial.

**5. Confira a conexão com o banco**

Abra o arquivo `config/conecta.php` e confira as configurações de conexão:

```php
$comp  = "localhost";
$user  = "root";
$senha = "";
$db    = "db_adocao";
```

Caso seu MySQL ou MariaDB utilize outras credenciais, ajuste os valores conforme sua instalação.

**6. Acesse o sistema**

Com o Apache e o banco de dados em execução, acesse:

```text
http://localhost/fatec-web-petmeet/pages/index.php
```

---

## Primeiro acesso

Após importar o banco de dados, utilize a conta administrativa criada pelo script SQL:

| Campo | Valor |
|---|---|
| E-mail | `admin@email.com` |
| Senha | `Admin@123` |

### Como testar os três níveis de acesso

1. **Administrador:** entre com a conta inicial e utilize a opção **Cadastrar ONG** para criar uma conta de ONG. Os relatórios administrativos também ficam disponíveis nesse perfil.
2. **ONG:** saia da conta administrativa e entre com os dados da ONG cadastrada. Utilize a opção **Cadastrar Animal** para adicionar um animal com foto. Também será possível editar seus animais e responder aos pedidos de adoção recebidos.
3. **Usuário comum:** saia da conta da ONG e utilize a opção **Criar conta**. Depois de entrar, será possível visualizar os animais, enviar pedidos de adoção e acompanhar as solicitações em **Meus pedidos**.

---

## Solução de problemas

| Problema | Possível causa e solução |
|---|---|
| Página em branco ou erro de conexão | Verifique se o Apache e o MySQL/MariaDB estão em execução e confira as configurações em `config/conecta.php`. |
| Erro `Unknown database 'db_adocao'` | O script `sql/banco.sql` ainda não foi importado. |
| Imagem não aparece ou upload falha | Verifique se a pasta `uploads/animais/` existe e possui permissão de escrita para o servidor. |
| Página sem estilos | Verifique a conexão com a internet, pois o Bootstrap e as fontes são carregados via CDN. |
| Erro ao acessar uma página restrita | Verifique se o usuário está autenticado e possui o nível de acesso necessário. |

---

## Links do projeto

- **Repositório no GitHub:** [Link](https://github.com/luis-f-rios/fatec-web-petmeet)
- **Vídeo do sistema funcionando:** [Link](https://www.youtube.com/watch?v=pv2_7bKDFYE)
- **Relatório do projeto:** [Link](https://github.com/luis-f-rios/fatec-web-petmeet/blob/main/docs/Relat%C3%B3rio%20do%20Projeto%20de%20Curriculariza%C3%A7%C3%A3o%20da%20Extens%C3%A3o.docx.pdf)
- **Manual de utilização:** [Link](https://github.com/luis-f-rios/fatec-web-petmeet/blob/main/docs/Manual_PetMeet.pdf)

---

## Licença e uso

Projeto acadêmico desenvolvido para fins educacionais, como parte da disciplina de Eletiva I - Programação Web, da Fatec - Araraquara.

---

*Fatec - Araraquara — 2º Ano / 4º Semestre*
