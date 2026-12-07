"""Build local delivery PDFs and an XLSX using Python's standard library and Edge."""

from html import escape
from pathlib import Path
import re
import subprocess
import tempfile
import zipfile
import xml.etree.ElementTree as ET


ROOT = Path(__file__).resolve().parents[2]
OUT = Path(__file__).resolve().parent


def inline(text: str) -> str:
    text = escape(text, quote=False)
    text = re.sub(r"`([^`]+)`", r"<code>\1</code>", text)
    text = re.sub(r"\*\*(.+?)\*\*", r"<strong>\1</strong>", text)
    text = re.sub(r'\[([^\]]+)\]\(([^)]+)\)', r'<a href="\2">\1</a>', text)
    return text


def render_markdown(text: str) -> str:
    lines = text.splitlines()
    result: list[str] = []
    index = 0
    while index < len(lines):
        line = lines[index]
        if not line.strip():
            index += 1
            continue
        if line.startswith("#"):
            level = min(len(line) - len(line.lstrip("#")), 4)
            result.append(f"<h{level}>{inline(line[level:].strip())}</h{level}>")
            index += 1
            continue
        if line.startswith("|"):
            rows = []
            while index < len(lines) and lines[index].startswith("|"):
                cells = [cell.strip() for cell in lines[index].strip().strip("|").split("|")]
                if not all(re.fullmatch(r":?-{3,}:?", cell) for cell in cells):
                    rows.append(cells)
                index += 1
            if rows:
                result.append("<table><thead><tr>" + "".join(f"<th>{inline(c)}</th>" for c in rows[0]) + "</tr></thead><tbody>")
                for row in rows[1:]:
                    result.append("<tr>" + "".join(f"<td>{inline(c)}</td>" for c in row) + "</tr>")
                result.append("</tbody></table>")
            continue
        if line.startswith("- "):
            items = []
            while index < len(lines) and lines[index].startswith("- "):
                items.append(f"<li>{inline(lines[index][2:])}</li>")
                index += 1
            result.append("<ul>" + "".join(items) + "</ul>")
            continue
        if line.startswith("> "):
            items = []
            while index < len(lines) and lines[index].startswith("> "):
                items.append(inline(lines[index][2:]))
                index += 1
            result.append("<blockquote>" + "<br>".join(items) + "</blockquote>")
            continue
        paragraph = [line.strip()]
        index += 1
        while index < len(lines) and lines[index].strip() and not lines[index].startswith(("#", "|", "- ", "> ")):
            paragraph.append(lines[index].strip())
            index += 1
        result.append("<p>" + inline(" ".join(paragraph)) + "</p>")
    return "\n".join(result)


def build_pdfs() -> None:
    edge_candidates = [
        Path(r"C:\Program Files (x86)\Microsoft\Edge\Application\msedge.exe"),
        Path(r"C:\Program Files\Microsoft\Edge\Application\msedge.exe"),
    ]
    edge = next((path for path in edge_candidates if path.exists()), None)
    if edge is None:
        raise RuntimeError("Microsoft Edge was not found; PDF files were not generated.")

    logo_uri = "../../frontend/assets/logos/logo.png"
    style = """
@page { size: A4; margin: 18mm 17mm 20mm; }
* { box-sizing: border-box; }
body { margin:0; color:#202020; font:10.5pt/1.55 Arial,sans-serif; }
header { display:flex; align-items:center; gap:18px; border-bottom:3px solid #e9c664; padding-bottom:12px; margin-bottom:24px; }
header img { width:66px; height:auto; } header div { font-size:10pt; color:#666; }
h1 { color:#111; font:bold 24pt Georgia,serif; margin:8px 0 18px; }
h2 { color:#232323; font:bold 16pt Georgia,serif; margin:24px 0 8px; border-bottom:1px solid #e9c664; padding-bottom:4px; }
h3 { font-size:12pt; margin:18px 0 6px; } p { margin:8px 0; }
ul { padding-left:22px; } li { margin:4px 0; }
table { border-collapse:collapse; width:100%; margin:12px 0 18px; font-size:9pt; }
tr { page-break-inside:avoid; } th { background:#171717; color:#fff; text-align:left; }
th,td { border:1px solid #ccc; padding:7px; vertical-align:top; }
blockquote { border-left:4px solid #e9c664; padding:8px 12px; margin:14px 0; background:#f6f3e9; }
code { font-family:Consolas,monospace; font-size:9pt; } a { color:#715913; }
footer { margin-top:28px; border-top:1px solid #ddd; padding-top:8px; color:#777; font-size:8pt; }
"""
    with tempfile.TemporaryDirectory(prefix="estilo-pdf-") as temp_dir:
        profile = Path(temp_dir) / "edge-profile"
        for stem, title in [("escopo", "Escopo do Projeto"), ("design-guide", "Design Guide")]:
            markdown = (OUT / f"{stem}.md").read_text(encoding="utf-8")
            page = (
                '<!doctype html><html lang="pt-BR"><head><meta charset="utf-8">'
                f"<title>{title} - Estilo Barbearia</title><style>{style}</style></head><body>"
                f'<header><img src="{logo_uri}" alt=""><div><strong>ESTILO BARBEARIA</strong>'
                "<br>Projeto Integrador II - Documento de entrega final</div></header>"
                f"{render_markdown(markdown)}"
                "<footer>Preparado a partir do repositório em 06/12/2026. Revisão da equipe pendente.</footer>"
                "</body></html>"
            )
            html_path = OUT / f"{stem}.html"
            html_path.write_text(page, encoding="utf-8")
            target = OUT / f"{stem}.pdf"
            command = [
                str(edge), "--headless", "--disable-gpu", "--no-pdf-header-footer",
                f"--user-data-dir={profile}", f"--print-to-pdf={target}", html_path.as_uri(),
            ]
            subprocess.run(command, check=True, stdout=subprocess.DEVNULL, stderr=subprocess.PIPE, timeout=60)
            if not target.exists() or target.stat().st_size < 1000:
                raise RuntimeError(f"PDF generation did not produce a usable file: {target.name}")


def column_name(number: int) -> str:
    result = ""
    while number:
        number, remainder = divmod(number - 1, 26)
        result = chr(65 + remainder) + result
    return result


def worksheet(rows: list[list[str]]) -> str:
    xml = ['<?xml version="1.0" encoding="UTF-8" standalone="yes"?>',
           '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>']
    for row_index, row in enumerate(rows, 1):
        xml.append(f'<row r="{row_index}">')
        for column_index, value in enumerate(row, 1):
            reference = f"{column_name(column_index)}{row_index}"
            xml.append(f'<c r="{reference}" t="inlineStr"><is><t xml:space="preserve">{escape(value)}</t></is></c>')
        xml.append("</row>")
    xml.append("</sheetData></worksheet>")
    return "".join(xml)


def build_workbook() -> None:
    sheets = {
        "Cronograma": [
            ["Etapa", "Janela sugerida", "Atividade", "Responsavel", "Situacao"],
            ["Consolidar conteudo", "Semana 1", "Revisar escopo, requisitos e limitacoes", "A definir", "Proposta"],
            ["Documentar banco", "Semana 1", "Validar schema, dicionario, DER, DDL, DML, DQL e dump", "A definir", "Proposta"],
            ["Design e README", "Semana 2", "Conferir Figma, manual e preparar capturas reais", "A definir", "Proposta"],
            ["Ensaiar demonstracao", "Semana 2", "Preparar contas e ensaiar fluxos e contingencia", "A definir", "Proposta"],
            ["Finalizar apresentacao", "Semana 3", "Montar slides, distribuir falas e ensaiar perguntas", "A definir", "Proposta"],
            ["Divulgar projeto", "Semana 3", "Gravar video e preparar post de LinkedIn", "A definir", "Proposta"],
        ],
        "Entregaveis": [
            ["Entregavel", "Evidencia desejada", "Responsavel", "Estado"],
            ["Escopo e requisitos", "Documentos revisados pela equipe", "A definir", "Rascunho preparado"],
            ["Modelo do banco", "Schema, dicionario, MER e DER conferidos", "A definir", "Rascunho preparado"],
            ["Repositorio", "Visibilidade publica e contribuicoes verificadas", "A definir", "A confirmar"],
            ["Apresentacao", "Slides e demonstracao ensaiados", "A definir", "A fazer"],
            ["LinkedIn", "Post com video, repositorio e integrantes marcados", "A definir", "A fazer"],
        ],
    }
    workbook = ('<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
                'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets>'
                '<sheet name="Cronograma" sheetId="1" r:id="rId1"/>'
                '<sheet name="Entregaveis" sheetId="2" r:id="rId2"/></sheets></workbook>')
    relationships = ('<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                     '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                     '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
                     '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet2.xml"/>'
                     '</Relationships>')
    root_relationships = ('<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                          '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                          '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
                          '</Relationships>')
    content_types = ('<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                     '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
                     '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
                     '<Default Extension="xml" ContentType="application/xml"/>'
                     '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
                     '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
                     '<Override PartName="/xl/worksheets/sheet2.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
                     '</Types>')
    target = OUT / "cronograma.xlsx"
    with zipfile.ZipFile(target, "w", zipfile.ZIP_DEFLATED) as archive:
        archive.writestr("[Content_Types].xml", content_types)
        archive.writestr("_rels/.rels", root_relationships)
        archive.writestr("xl/workbook.xml", workbook)
        archive.writestr("xl/_rels/workbook.xml.rels", relationships)
        for index, rows in enumerate(sheets.values(), 1):
            archive.writestr(f"xl/worksheets/sheet{index}.xml", worksheet(rows))
    with zipfile.ZipFile(target) as archive:
        if archive.testzip() is not None:
            raise RuntimeError("The XLSX archive failed its CRC check.")
        for part in ("xl/workbook.xml", "xl/worksheets/sheet1.xml", "xl/worksheets/sheet2.xml"):
            ET.fromstring(archive.read(part))


if __name__ == "__main__":
    build_pdfs()
    build_workbook()
    print("PDFs, HTML print sources, and cronograma.xlsx generated.")
