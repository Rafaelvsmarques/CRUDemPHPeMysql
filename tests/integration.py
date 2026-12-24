"""HTTP/MySQL integration checks for an isolated, synthetic CRUD database."""
import http.cookiejar
import json
import os
import re
import socket
import subprocess
import time
import urllib.error
import urllib.parse
import urllib.request


def db(code, *values):
    script = 'define("CRUD_ENTRY", true); require "config.php"; ' + code
    return subprocess.check_output(["php", "-r", script, *values], text=True).strip()


def check(condition, description):
    if not condition:
        raise AssertionError(description)
    print("PASS:", description, flush=True)


def run():
    # Refuse accidental execution against any database other than the CI lab.
    if os.getenv("CRUD_DB_NAME") != "crud_ci" or os.getenv("CRUD_DB_HOST") != "127.0.0.1":
        raise RuntimeError("Use the isolated crud_ci database on loopback.")
    db('$conn->query(file_get_contents("schema.sql"));')
    check(db('echo $conn->query("SELECT COUNT(*) FROM usuarios")->fetch_row()[0];') == "0", "empty lab database")
    with socket.socket() as sock:
        sock.bind(("127.0.0.1", 0))
        port = sock.getsockname()[1]
    proc = subprocess.Popen(["php", "-S", f"127.0.0.1:{port}"], stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL)
    base = f"http://127.0.0.1:{port}/index.php"
    client = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))

    def request(query="", data=None):
        encoded = urllib.parse.urlencode(data).encode() if data is not None else None
        try:
            with client.open(base + query, data=encoded, timeout=5) as response:
                return response.status, response.read().decode(), response.url
        except urllib.error.HTTPError as error:
            return error.code, error.read().decode(), error.url

    def csrf(html):
        return re.search(r'name="csrf" value="([a-f0-9]{64})"', html).group(1)

    try:
        for _ in range(30):
            try:
                status, html, _ = request("?page=novo")
                break
            except urllib.error.URLError:
                time.sleep(0.2)
        else:
            raise RuntimeError("PHP server did not start")
        check(status == 200, "new user page")
        token = csrf(html)
        record = {"acao":"cadastrar", "nome":"<b>Demo</b>", "email":"demo@example.test",
                  "senha":"synthetic-pass-123", "data_nasc":"2000-01-01", "csrf":token}
        check(request("?page=salvar", {**record, "csrf":"bad"})[0] == 403, "bad CSRF rejected")
        check(request("?page=salvar", {**record, "email":"invalid"})[0] == 400, "invalid email rejected")
        check(request("?page=salvar")[0] == 403, "GET mutation rejected")
        status, html, url = request("?page=salvar", record)
        check(status == 200 and url.endswith("?page=listar"), "create and redirect")
        check("&lt;b&gt;Demo&lt;/b&gt;" in html and "<b>Demo</b>" not in html, "list escapes markup")
        stored = json.loads(db('echo json_encode($conn->query("SELECT id,senha FROM usuarios")->fetch_assoc());'))
        user_id = str(stored["id"])
        check(stored["senha"] != record["senha"] and stored["senha"] not in html, "password hash not exposed")
        check(db('echo password_verify($argv[1], $argv[2]) ? "yes" : "no";', record["senha"], stored["senha"]) == "yes", "stored hash verifies")
        status, edit, _ = request("?page=editar&id=" + user_id)
        check(status == 200 and stored["senha"] not in edit, "edit form hides hash")
        status, html, _ = request("?page=salvar", {**record, "acao":"editar", "id":user_id, "nome":"Updated demo", "senha":"", "csrf":csrf(edit)})
        check(status == 200 and "Updated demo" in html, "update flow")
        check(db('echo $conn->query("SELECT senha FROM usuarios")->fetch_row()[0];') == stored["senha"], "blank password preserves hash")
        check(request("?page=salvar", {"acao":"excluir", "id":"1 OR 1=1", "csrf":token})[0] == 400, "invalid id rejected")
        status, html, _ = request("?page=salvar", {"acao":"excluir", "id":user_id, "csrf":token})
        check(status == 200 and "Nenhum registro encontrado" in html, "delete flow")
        check(db('echo $conn->query("SELECT COUNT(*) FROM usuarios")->fetch_row()[0];') == "0", "database empty after delete")
    finally:
        proc.terminate()
        proc.wait(timeout=5)


if __name__ == "__main__":
    run()
