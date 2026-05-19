import openpyxl
from openpyxl.styles import PatternFill, Font, Alignment, Border, Side
from openpyxl.utils import get_column_letter

BUYER_COLORS = {
    'ANDREIA':   ('1565C0', 'FFFFFF'),
    'CRISTIANE': ('6A1B9A', 'FFFFFF'),
    'ELIZABETH': ('00695C', 'FFFFFF'),
    'FERNANDO':  ('E65100', 'FFFFFF'),
    'LUIZ':      ('4527A0', 'FFFFFF'),
    'MARCELO':   ('558B2F', 'FFFFFF'),
    'RODRIGO':   ('00838F', 'FFFFFF'),
    'TALITA':    ('AD1457', 'FFFFFF'),
    'TANIA':     ('37474F', 'FFFFFF'),
    'PRODUCAO':  ('BF360C', 'FFFFFF'),
}

HEADER_COLOR = '263238'

src = r'c:\Users\antonio.barbosa\OneDrive - autopel.com\Área de Trabalho\Compras - Laravel\Referencias\Relatorio de Revenda 19-05-2026.xlsx'
dst = r'c:\Users\antonio.barbosa\OneDrive - autopel.com\Área de Trabalho\Compras - Laravel\Referencias\Compradores e Produtos.xlsx'

print("Lendo ficheiro de origem...")
wb_src = openpyxl.load_workbook(src, read_only=True, data_only=True)
ws_geral = wb_src['Geral ']

products = []
for row in ws_geral.iter_rows(min_row=2, values_only=True):
    comprador, codigo, descricao, marca, ponto_pedido, comprar, ult_preco, valor_total, med_contr, med_venda, total_media, vlr_estoque, fisico, reserva, disponivel, vend_prot, ruptura, comprado, dt_entrega, prc_compra, pedido, est_dias, subgrupo = row
    if codigo and str(codigo).strip():
        products.append({
            'comprador': str(comprador).strip() if comprador else '',
            'codigo': str(codigo).strip() if codigo else '',
            'descricao': str(descricao).strip() if descricao else '',
            'marca': str(marca).strip() if marca else '',
            'subgrupo': str(subgrupo).strip() if subgrupo else '',
            'fisico': fisico,
            'disponivel': disponivel,
            'comprar': comprar,
            'ruptura': ruptura,
            'ult_preco': ult_preco,
            'est_dias': est_dias,
            'pedido': str(pedido).strip() if pedido else '',
            'dt_entrega': str(dt_entrega).strip() if dt_entrega else '',
        })

print(f"Total de produtos: {len(products)}")

def buyer_key(nome):
    nome_upper = nome.upper()
    for key in BUYER_COLORS:
        if key in nome_upper:
            return key
    return None

wb = openpyxl.Workbook()

# ── ABA RESUMO ──────────────────────────────────────────────────────────────
ws_resumo = wb.active
ws_resumo.title = 'Resumo'

for col, width in zip('ABCDE', [22, 16, 16, 16, 20]):
    ws_resumo.column_dimensions[col].width = width

ws_resumo.merge_cells('A1:E1')
c = ws_resumo['A1']
c.value = 'RELATÓRIO DE COMPRADORES E PRODUTOS'
c.font = Font(bold=True, color='FFFFFF', size=14)
c.fill = PatternFill('solid', fgColor=HEADER_COLOR)
c.alignment = Alignment(horizontal='center', vertical='center')
ws_resumo.row_dimensions[1].height = 32

headers_resumo = ['Comprador', 'Total Produtos', 'Em Ruptura', 'Com Pedido', 'Valor em Estoque']
for col, h in enumerate(headers_resumo, 1):
    cell = ws_resumo.cell(row=2, column=col, value=h)
    cell.font = Font(bold=True, color='FFFFFF', size=10)
    cell.fill = PatternFill('solid', fgColor='455A64')
    cell.alignment = Alignment(horizontal='center', vertical='center')
ws_resumo.row_dimensions[2].height = 22

buyers_order = {}
for p in products:
    b = p['comprador']
    if b not in buyers_order:
        buyers_order[b] = {'total': 0, 'ruptura': 0, 'com_pedido': 0}
    buyers_order[b]['total'] += 1
    if p['ruptura'] and isinstance(p['ruptura'], (int, float)) and p['ruptura'] < 0:
        buyers_order[b]['ruptura'] += 1
    if p['pedido']:
        buyers_order[b]['com_pedido'] += 1

thin = Side(style='thin', color='B0BEC5')
border = Border(left=thin, right=thin, top=thin, bottom=thin)

row_r = 3
for buyer, stats in buyers_order.items():
    key = buyer_key(buyer)
    bg, fg = BUYER_COLORS.get(key, ('ECEFF1', '000000')) if key else ('ECEFF1', '000000')

    vlr = sum(
        (p['ult_preco'] or 0) * (p['fisico'] or 0)
        for p in products if p['comprador'] == buyer
    )

    row_data = [buyer, stats['total'], stats['ruptura'], stats['com_pedido'], vlr]
    for col, val in enumerate(row_data, 1):
        cell = ws_resumo.cell(row=row_r, column=col, value=val)
        cell.fill = PatternFill('solid', fgColor=bg)
        cell.font = Font(bold=(col == 1), color=fg, size=10)
        cell.alignment = Alignment(horizontal='center' if col > 1 else 'left', vertical='center')
        cell.border = border
        if col == 5 and isinstance(val, (int, float)):
            cell.number_format = 'R$ #,##0.00'
    ws_resumo.row_dimensions[row_r].height = 20
    row_r += 1

ws_resumo.freeze_panes = 'A3'

# ── ABA POR COMPRADOR ────────────────────────────────────────────────────────
cols_info = [
    ('Código',       12, 'codigo'),
    ('Descrição',    55, 'descricao'),
    ('Marca',        20, 'marca'),
    ('SubGrupo',     10, 'subgrupo'),
    ('Físico',       10, 'fisico'),
    ('Disponível',   12, 'disponivel'),
    ('A Comprar',    11, 'comprar'),
    ('Ruptura',      10, 'ruptura'),
    ('Último Preço', 14, 'ult_preco'),
    ('Dias Estoque', 13, 'est_dias'),
    ('Pedido',       12, 'pedido'),
    ('Dt. Entrega',  13, 'dt_entrega'),
]

used_names = set()
for buyer in buyers_order:
    key = buyer_key(buyer)
    bg, fg = BUYER_COLORS.get(key, ('ECEFF1', '263238')) if key else ('ECEFF1', '263238')

    raw_name = buyer.split()[0].capitalize()
    sheet_name = raw_name
    suffix = 2
    while sheet_name in used_names:
        sheet_name = f"{raw_name}_{suffix}"
        suffix += 1
    used_names.add(sheet_name)

    ws = wb.create_sheet(title=sheet_name)

    ws.merge_cells(f'A1:{get_column_letter(len(cols_info))}1')
    title_cell = ws['A1']
    title_cell.value = f'PRODUTOS — {buyer}'
    title_cell.font = Font(bold=True, color=fg, size=13)
    title_cell.fill = PatternFill('solid', fgColor=bg)
    title_cell.alignment = Alignment(horizontal='center', vertical='center')
    ws.row_dimensions[1].height = 28

    for col, (label, width, _) in enumerate(cols_info, 1):
        cell = ws.cell(row=2, column=col, value=label)
        cell.font = Font(bold=True, color='FFFFFF', size=10)
        cell.fill = PatternFill('solid', fgColor='455A64')
        cell.alignment = Alignment(horizontal='center', vertical='center', wrap_text=True)
        ws.column_dimensions[get_column_letter(col)].width = width
        cell.border = border
    ws.row_dimensions[2].height = 22

    buyer_products = [p for p in products if p['comprador'] == buyer]
    for r_idx, p in enumerate(buyer_products, 3):
        is_ruptura = isinstance(p['ruptura'], (int, float)) and p['ruptura'] < 0
        for col, (_, _, field) in enumerate(cols_info, 1):
            val = p[field]
            if val is None:
                val = ''
            cell = ws.cell(row=r_idx, column=col, value=val)
            cell.font = Font(size=9, bold=(field == 'ruptura' and is_ruptura),
                             color=('C62828' if field == 'ruptura' and is_ruptura else '000000'))
            cell.alignment = Alignment(vertical='center', wrap_text=(col == 2))
            cell.border = border

            if field == 'ult_preco' and isinstance(val, (int, float)):
                cell.number_format = 'R$ #,##0.00'
            elif field in ('fisico', 'disponivel', 'comprar', 'ruptura', 'est_dias') and isinstance(val, (int, float)):
                cell.number_format = '#,##0.##'

            if is_ruptura:
                cell.fill = PatternFill('solid', fgColor='FFEBEE')
            else:
                cell.fill = PatternFill('solid', fgColor='F5F5F5' if r_idx % 2 == 0 else 'FFFFFF')

        ws.row_dimensions[r_idx].height = 16

    ws.freeze_panes = 'A3'
    ws.auto_filter.ref = f'A2:{get_column_letter(len(cols_info))}2'

    print(f"  Aba '{sheet_name}': {len(buyer_products)} produtos")

wb.save(dst)
print(f"\nFicheiro gerado: {dst}")
