<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

include("conexao.php");

$method = $_SERVER["REQUEST_METHOD"];

switch ($method) {

    case "POST":
        $data = json_decode(file_get_contents("php://input"), true);

        if (
            isset(
                $data["nome"],
                $data["email"],
                $data["senha"],
                $data["telefone"],
                $data["endereco"],
                $data["estado"],
                $data["data_nascimento"]
            )
        ) {
            $nome = $data["nome"];
            $email = $data["email"];
            $senha = password_hash($data["senha"], PASSWORD_DEFAULT);
            $telefone = $data["telefone"];
            $endereco = $data["endereco"];
            $estado = $data["estado"];
            $data_nascimento = $data["data_nascimento"];
        } else {
            http_response_code(400);
            echo json_encode(["erro" => "Todos os campos são obrigatórios"], JSON_UNESCAPED_UNICODE);
            exit();
        }

        if (!preg_match('/^[0-9]{9,12}$/', $telefone)) {
            http_response_code(400);
            echo json_encode(["erro" => "Telefone inválido. Deve conter entre 9 e 12 dígitos."], JSON_UNESCAPED_UNICODE);
            exit();
        }

        $check = $conn->prepare("SELECT id FROM api_usuarios WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            http_response_code(400);
            echo json_encode(["erro" => "Este email já foi cadastrado"], JSON_UNESCAPED_UNICODE);
            exit();
        }

        $sql = "INSERT INTO api_usuarios (nome, email, senha, telefone, endereco, estado, data_nascimento) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssss", $nome, $email, $senha, $telefone, $endereco, $estado, $data_nascimento);

        if ($stmt->execute()) {
            $id = $conn->insert_id;
            $result = $conn->query("SELECT id, nome, email, telefone, endereco, estado, data_nascimento, criado_em 
                                    FROM api_usuarios WHERE id = $id");
            $cliente = $result->fetch_assoc();
            echo json_encode(["mensagem" => "Cliente cadastrado com sucesso", "cliente" => $cliente], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(400);
            echo json_encode(["erro" => "Erro ao cadastrar cliente"], JSON_UNESCAPED_UNICODE);
        }
        break;


    case "GET":
        if (isset($_GET["id"])) {
            $id = intval($_GET["id"]);
            $stmt = $conn->prepare("SELECT id, nome, email, telefone, endereco, estado, data_nascimento, criado_em FROM api_usuarios WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $usuario = $result->fetch_assoc();

            if ($usuario) {
                echo json_encode($usuario, JSON_UNESCAPED_UNICODE);
            } else {
                http_response_code(404);
                echo json_encode(["erro" => "Usuário não encontrado"], JSON_UNESCAPED_UNICODE);
            }
        } else {
            $result = $conn->query("SELECT id, nome, email, telefone, endereco, estado, data_nascimento, criado_em FROM api_usuarios");
            $usuarios = [];

            while ($row = $result->fetch_assoc()) {
                $usuarios[] = $row;
            }

            echo json_encode($usuarios, JSON_UNESCAPED_UNICODE);
        }
        break;

    case "DELETE":
        parse_str(file_get_contents("php://input"), $_DELETE);
        if (isset($_GET["id"])) {
            $id = intval($_GET["id"]);

            $stmt = $conn->prepare("DELETE FROM api_usuarios WHERE id = ?");
            $stmt->bind_param("i", $id);

            if ($stmt->execute()) {
                if ($stmt->affected_rows > 0) {
                    echo json_encode(["mensagem" => "Usuário deletado com sucesso"], JSON_UNESCAPED_UNICODE);
                } else {
                    http_response_code(404);
                    echo json_encode(["erro" => "Usuário não encontrado"], JSON_UNESCAPED_UNICODE);
                }
            } else {
                http_response_code(500);
                echo json_encode(["erro" => "Erro ao deletar usuário"], JSON_UNESCAPED_UNICODE);
            }
        } else {
            http_response_code(400);
            echo json_encode(["erro" => "ID do usuário não fornecido"], JSON_UNESCAPED_UNICODE);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(["erro" => "Método não suportado"], JSON_UNESCAPED_UNICODE);
        break;
}
?>
