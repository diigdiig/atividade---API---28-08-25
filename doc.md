# Cadastra um novo usuário.

### Requisição JSON:
```json
{
  "nome": "João Victor",
  "email": "joao@example.com",
  "senha": "senha123",
  "telefone": "8923456789",
  "endereco": "Rua A, 123",
  "estado": "SP",
  "data_nascimento": "1990-01-01"
}
```

# Erros possíveis:

- 400: Campos obrigatórios ausentes
- 400: Email já cadastrado
- 400: Telefone inválido
- 500: Erro interno ou de conexão com o banco

# Lista todos os usuários cadastrados.
## Resposta de Sucesso:

```Json
[ 
  {
    "id": 1,
    "nome": "João Victor",
    "email": "joao@example.com",
    "telefone": "8923456789",
    "endereco": "Rua A, 123",
    "estado": "SP",
    "data_nascimento": "1990-01-01",
    "criado_em": "2025-08-28 12:00:00"
  },
  
]
```


# Retorna os dados de um usuário específico.

Resposta de Sucesso:
```json
{
  "id": 1,
  "nome": "João Victor",
  "email": "joao@example.com",
  "telefone": "8923456789",
  "endereco": "Rua A, 123",
  "estado": "SP",
  "data_nascimento": "1990-01-01",
  "criado_em": "2025-08-28 12:00:00"
}
```

## Erros possíveis:

- 404: Usuário não encontrado

- 400: ID inválido ou ausente

# Exclui o usuário com o ID especificado.

Resposta de Sucesso:

{
  "mensagem": "Usuário deletado com sucesso"
}


# Erros possíveis:

- 404: Usuário não encontrado

- 400: ID não fornecido

## Funcionamento Interno

Usa PHP procedural com mysqli, conecta ao banco de dados sistema_api
Dados são recebidos e enviados no formato JSON
As respostas seguem o padrão RESTful com códigos HTTP apropriados
Requisitos Técnicos
PHP 7.4 ou superior
MySQL

# Ferramentas para testes de API como Postman ou Insomnia

- Validações
Email deve ser único
- Telefone precisa ter de 9 a 12 dígitos numéricos
- Todos os campos são obrigatórios no cadastro