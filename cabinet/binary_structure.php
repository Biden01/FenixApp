<?php
session_start();
require_once('db_connect.php');
include('header.php');
?>
<style>
/* ============================================
   Referral Tree - Infinite Canvas Style
   ============================================ */

/* Viewport Container */
#tree-viewport {
    width: 100%;
    height: 80vh; /* Full viewport height minus header */
    overflow: hidden; /* Hide scrollbars, we use custom drag */
    position: relative;
    background: var(--bg-surface-dark, #151b26); /* Fallback */
    border: 1px solid rgba(218, 165, 32, 0.2);
    border-radius: 12px;
    cursor: grab;
    user-select: none; /* Prevent text selection while dragging */
}

#tree-viewport:active {
    cursor: grabbing;
}

/* The Movable/Zoomable Content Layer */
.tree-content {
    position: absolute;
    top: 0;
    left: 0;
    transform-origin: center top;
    transition: transform 0.1s ease-out; /* Smooth but fast for drag */
    width: 100%;
    min-height: 100%;
    display: flex;
    justify-content: center;
    padding-top: 50px;
}

/* Theme Adaptation */
[data-bs-theme="light"] #tree-viewport {
    background: #f8f9fa;
    border-color: rgba(218, 165, 32, 0.3);
}

/* Tree Styling */
.tree {
    display: flex;
    justify-content: center;
}

.tree ul {
    padding-top: 20px; 
    position: relative;
    transition: all 0.5s;
    display: flex;
    justify-content: center;
    margin: 0;
    padding-left: 0;
}

.tree li {
    float: left; text-align: center;
    list-style-type: none;
    position: relative;
    padding: 20px 5px 0 5px;
    transition: all 0.5s;
}

/* Connectors */
.tree li::before, .tree li::after{
    content: '';
    position: absolute; top: 0; right: 50%;
    border-top: 2px solid var(--tree-line-color, rgba(218, 165, 32, 0.4));
    width: 50%; height: 20px;
    z-index: 0;
}
.tree li::after{
    right: auto; left: 50%;
    border-left: 2px solid var(--tree-line-color, rgba(218, 165, 32, 0.4));
}

.tree li:only-child::after, .tree li:only-child::before { display: none; }
.tree li:only-child{ padding-top: 0;}
.tree li:first-child::before, .tree li:last-child::after{ border: 0 none; }
.tree li:last-child::before{
    border-right: 2px solid var(--tree-line-color, rgba(218, 165, 32, 0.4));
    border-radius: 0 5px 0 0;
}
.tree li:first-child::after{ border-radius: 5px 0 0 0; }
.tree ul ul::before{
    content: '';
    position: absolute; top: 0; left: 50%;
    border-left: 2px solid var(--tree-line-color, rgba(218, 165, 32, 0.4));
    width: 0; height: 20px;
    z-index: 0;
}

/* Node Card */
.node-card {
    background: var(--card-bg, #1e2632);
    border: 1px solid rgba(218, 165, 32, 0.2);
    padding: 8px;
    border-radius: 12px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    position: relative;
    z-index: 10;
    width: 90px;
    cursor: pointer;
    transition: all 0.3s;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

[data-bs-theme="light"] .node-card {
    background: #ffffff;
    border-color: #e0e0e0;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.node-card:hover {
    transform: translateY(-5px) scale(1.05);
    box-shadow: 0 8px 25px rgba(218, 165, 32, 0.4);
    border-color: #DAA520;
}

.node-avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    border: 2px solid #DAA520;
    margin-bottom: 4px;
    object-fit: cover;
}

.node-name {
    font-size: 10px;
    font-weight: 600;
    color: var(--text-primary, #fff);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    width: 100%;
    text-align: center;
}

[data-bs-theme="light"] .node-name { color: #2c3e50; }

.node-id {
    font-size: 8px;
    color: rgba(255,255,255,0.6);
}
[data-bs-theme="light"] .node-id { color: #888; }

.node-empty {
    border: 1px dashed rgba(128,128,128,0.3);
    background: rgba(128,128,128,0.05);
    box-shadow: none;
    opacity: 0.7;
}

/* Controls Overlay */
.tree-controls {
    position: absolute;
    bottom: 20px;
    right: 20px;
    display: flex;
    flex-direction: column;
    gap: 10px;
    z-index: 100;
}

.tree-control-btn {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: var(--card-bg, #1e2632);
    border: 1px solid rgba(218, 165, 32, 0.3);
    color: #DAA520;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    transition: all 0.2s;
}

[data-bs-theme="light"] .tree-control-btn {
    background: #fff;
    color: #DAA520;
}

.tree-control-btn:hover {
    background: #DAA520;
    color: #fff;
}
</style>

<!-- Structure -->
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            
            <div class="row mb-3">
                <div class="col-12 d-flex justify-content-between align-items-center">
                   <div>
                       <h4 class="mb-0">Бинарное дерево</h4>
                       <p class="text-muted fs-12 mb-0">Масштабируйте и перемещайте для удобства</p>
                   </div>
                   <div class="d-flex gap-2">
                       <button class="btn btn-outline-secondary btn-sm" id="btnUp" style="display:none;" onclick="goUp()"><i class="ri-arrow-up-line"></i> На уровень выше</button>
                       <button class="btn btn-primary btn-sm" onclick="fetchTree(currentRootUid)"><i class="ri-refresh-line"></i> Обновить</button>
                   </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card bg-transparent border-0">
                        <div class="card-body p-0 position-relative">
                            
                            <!-- Tree Viewport -->
                            <div id="tree-viewport">
                                <div class="tree-content" id="tree-content">
                                    <div class="tree" id="treeRoot">
                                        <!-- Rendered via JS -->
                                        <div class="spinner-border text-warning m-5" role="status"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Controls -->
                            <div class="tree-controls">
                                <button class="tree-control-btn" onclick="zoomIn()" title="Увеличить"><i class="ri-add-line fs-20"></i></button>
                                <button class="tree-control-btn" onclick="zoomOut()" title="Уменьшить"><i class="ri-subtract-line fs-20"></i></button>
                                <button class="tree-control-btn" onclick="resetView()" title="Сбросить вид"><i class="ri-focus-3-line fs-20"></i></button>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Modal for User Info -->
<div class="modal fade" id="nodeModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Информация о партнере</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <img id="modalAvatar" src="" class="rounded-circle mb-3 border border-3 border-warning" style="width:80px;height:80px;object-fit:cover;">
        <h5 id="modalFio" class="fw-bold fs-16 mb-1"></h5>
        <div class="badge bg-warning text-dark mb-3" id="modalRang"></div>
        <div class="text-muted fs-12 mb-3">ID: <span id="modalUid"></span></div>
        
        <div class="row text-center g-2 mb-3">
            <div class="col-6">
                <div class="p-2 border rounded bg-light bg-opacity-10">
                    <div class="fs-10 text-muted uppercase">Левая</div>
                    <div class="fw-bold text-warning" id="modalLeftVol">0</div>
                </div>
            </div>
            <div class="col-6">
                <div class="p-2 border rounded bg-light bg-opacity-10">
                    <div class="fs-10 text-muted uppercase">Правая</div>
                    <div class="fw-bold text-warning" id="modalRightVol">0</div>
                </div>
            </div>
        </div>

        <!-- ACTIONS -->
        <div class="d-grid gap-2">
            <button type="button" class="btn btn-outline-warning btn-sm" id="btnFocusTree">
                <i class="ri-node-tree me-2"></i> Показать структуру
            </button>
            <?php if (isset($_SESSION['login']) && $_SESSION['login'] == '1') { ?>
            <a href="#" id="btnLoginAs" class="btn btn-danger btn-sm">
                <i class="ri-login-box-line me-2"></i> Войти в кабинет
            </a>
            <?php } ?>
        </div>

      </div>
    </div>
  </div>
</div>

<script>
// --- GLOBAL STATE ---
let currentData = {};
let currentRootPos = 0;
let currentRootUid = 0;
let initialRootUid = 0;
let historyStack = [];

// Zoom/Pan State
let scale = 1;
let emotion = { x: 0, y: 0 };
let isDragging = false;
let startX, startY;

const viewport = document.getElementById('tree-viewport');
const content = document.getElementById('tree-content');

// --- ZOOM & PAN FUNCTIONALITY ---
viewport.addEventListener('mousedown', (e) => {
    isDragging = true;
    startX = e.clientX - emotion.x;
    startY = e.clientY - emotion.y;
    viewport.style.cursor = 'grabbing';
});

window.addEventListener('mouseup', () => {
    isDragging = false;
    viewport.style.cursor = 'grab';
});

window.addEventListener('mousemove', (e) => {
    if (!isDragging) return;
    e.preventDefault();
    emotion.x = e.clientX - startX;
    emotion.y = e.clientY - startY;
    updateTransform();
});

viewport.addEventListener('wheel', (e) => {
    e.preventDefault();
    const delta = e.deltaY * -0.001; 
    const newScale = Math.min(Math.max(0.3, scale + delta), 3); // Limit zoom 0.3x to 3x
    scale = newScale;
    updateTransform();
});

function updateTransform() {
    content.style.transform = `translate(${emotion.x}px, ${emotion.y}px) scale(${scale})`;
}

function zoomIn() {
    scale = Math.min(scale + 0.2, 3);
    updateTransform();
}

function zoomOut() {
    scale = Math.max(scale - 0.2, 0.3);
    updateTransform();
}

function resetView() {
    scale = 1;
    emotion = { x: 0, y: 0 };
    updateTransform();
}


// --- TREE LOGIC ---

function fetchTree(userId = null) {
    // Show spinner in tree
    // Note: We don't clear #treeRoot immediately to avoid flicker if updating, but here we can
    
    let url = 'get_binary_tree_api.php';
    if(userId) url += '?user_id=' + userId;

    $.getJSON(url, function(data) {
        if(data.error) {
            console.error(data.error);
            return;
        }
        
        currentData = data.nodes;
        currentRootPos = data.root_pos;
        
        let rootNode = currentData[currentRootPos];
        if(rootNode) {
            currentRootUid = rootNode.uid;
            if(initialRootUid === 0) initialRootUid = rootNode.uid;
        }

        updateUI();
        renderTree();
        
        // Centering logic roughly (optional)
        // resetView(); 
    }).fail(function() {
        console.error("API Error");
    });
}

function updateUI() {
    if(historyStack.length > 0) $('#btnUp').show();
    else $('#btnUp').hide();
}

function goUp() {
    if(historyStack.length > 0) {
       let prevUid = historyStack.pop();
       fetchTree(prevUid);
    }
}

function renderTree() {
    if(!currentData[currentRootPos]) {
         $('#treeRoot').html('<div>Данные не найдены</div>');
         return;
    }
    let html = '<ul>' + renderNode(currentRootPos, 1) + '</ul>';
    $('#treeRoot').html(html);
}

function renderNode(pos, level) {
    let node = currentData[pos];
    let html = '<li>';
    
    if (node) {
        html += `
            <div class="node-card" onclick="showModal('${pos}')">
                <img src="${node.avatar}" class="node-avatar">
                <div class="node-name" title="${node.fio}">${node.fio || 'Пользователь'}</div>
                <div class="node-id">#${node.uid}</div>
            </div>
        `;
    } else {
        html += `
            <div class="node-card node-empty">
                <div class="node-avatar d-flex align-items-center justify-content-center text-muted" style="border:none;">
                    <i class="ri-add-line"></i>
                </div>
                <div class="node-name text-muted">Пусто</div>
            </div>
        `;
    }

    // Render children up to 5 levels deep for better view
    if (level < 5) {
        html += '<ul>';
        html += renderNode(pos * 2, level + 1);
        html += renderNode(pos * 2 + 1, level + 1);
        html += '</ul>';
    }
    
    html += '</li>';
    return html;
}

function showModal(pos) {
    let node = currentData[pos];
    if(!node) return;
    
    $('#modalFio').text(node.fio);
    $('#modalUid').text(node.uid);
    $('#modalAvatar').attr('src', node.avatar);
    $('#modalRang').text(getRankName(node.rang));
    $('#modalLeftVol').text(Number(node.left_vol).toLocaleString());
    $('#modalRightVol').text(Number(node.right_vol).toLocaleString());
    $('#btnLoginAs').attr('href', 'admin_auth_user.php?uid=' + node.uid); // Setup Auth Link
    
    // Setup Focus Button
    $('#btnFocusTree').off('click').on('click', function() {
        if(currentRootUid != node.uid) {
            historyStack.push(currentRootUid);
            $('#nodeModal').modal('hide');
            fetchTree(node.uid);
        } else {
             $('#nodeModal').modal('hide');
        }
    });
    
    var myModal = new bootstrap.Modal(document.getElementById('nodeModal'));
    myModal.show();
}

function getRankName(rank) {
    const ranks = {
        0: 'Партнер', 1: 'Менеджер', 2: 'Бронзовый директор', 3: 'Серебряный директор',
        4: 'Золотой директор', 5: 'Рубиновый директор', 6: 'Алмазный директор',
        7: 'Сапфировый директор', 8: 'Изумрудный директор', 9: 'Бриллиантовый директор',
        10: 'Советник', 11: 'Партнер советника' 
    };
    return ranks[rank] || 'Партнер';
}

$(document).ready(function() {
    fetchTree();
});
</script>

<?php
include('footer.php');
?>