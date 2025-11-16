<?php
/**
 * 弹簧摆动效果组件
 * 使用方法：include_once 'spring-include.php';
 * 然后调用 echo renderSpringPendulum($config);
 */

/**
 * 渲染弹簧摆动组件
 * @param array $config 配置参数
 * @return string HTML字符串
 */
function renderSpringPendulum($config = []) {
    // 默认配置
    $defaultConfig = [
        'image_url' => 'https://picsum.photos/seed/pendulum/80/80.jpg',
        'spring_height' => 200,
        'image_size' => 80,
        'bg_color' => 'transparent',
        'base_color_top' => '#4a4a4a',
        'base_color_bottom' => '#2c2c2c',
        'spring_color' => '#555',
        'image_border_radius' => '50',
        'image_bg' => '#fff',
        'image_border' => '#ddd',
        'damping' => 0.985,
        'spring_constant' => 0.02,
        'max_angle' => 60,
        'container_id' => 'spring-pendulum-' . uniqid(),
        'show_config' => false
    ];

    // 合并配置
    $config = array_merge($defaultConfig, $config);

    // 生成弹簧线圈
    $coilCount = floor($config['spring_height'] / 20);
    $coils = '';
    for ($i = 0; $i < $coilCount; $i++) {
        $coils .= '<div class="spring-coil"></div>';
    }

    // 生成配置面板
    $configPanel = '';
    if ($config['show_config']) {
        $configPanel = <<<HTML
    <!-- 配置面板 -->
    <div class="config-panel">
        <h3>配置参数</h3>
        <div class="config-item">
            <label for="imageUrl-{$config['container_id']}">图片URL:</label>
            <input type="text" id="imageUrl-{$config['container_id']}" value="{$config['image_url']}">
            <button onclick="updateImage('{$config['container_id']}')">更新图片</button>
        </div>
        <div class="config-item">
            <label for="springHeightInput-{$config['container_id']}">弹簧高度 (px):</label>
            <input type="number" id="springHeightInput-{$config['container_id']}" value="{$config['spring_height']}" min="100" max="400">
            <button onclick="updateSpringHeight('{$config['container_id']}')">更新高度</button>
        </div>
        <div class="config-item">
            <label for="imageSizeInput-{$config['container_id']}">图片大小 (px):</label>
            <input type="number" id="imageSizeInput-{$config['container_id']}" value="{$config['image_size']}" min="40" max="150">
            <button onclick="updateImageSize('{$config['container_id']}')">更新大小</button>
        </div>
    </div>
HTML;
    }

    // 生成HTML
    $html = <<<HTML
<div class="spring-widget-container" id="{$config['container_id']}" data-damping="{$config['damping']}" data-spring-constant="{$config['spring_constant']}">
    <style>
        #{$config['container_id']} .spring-widget {
            position: relative;
            width: 100%;
            height: {$config['spring_height']}px;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
        }

        #{$config['container_id']} .base {
            position: relative;
            width: 200px;
            height: 40px;
            background: linear-gradient(to bottom, {$config['base_color_top']}, {$config['base_color_bottom']});
            margin: 0 auto;
            border-radius: 5px 5px 0 0;
            box-shadow: 0 -5px 15px rgba(0, 0, 0, 0.3);
            z-index: 10;
        }

        #{$config['container_id']} .pendulum-assembly {
            position: absolute;
            bottom: 40px;
            left: 50%;
            transform: translateX(-50%);
            transform-origin: bottom center;
            transition: none;
            cursor: grab;
            user-select: none;
        }

        #{$config['container_id']} .spring-connector {
            position: absolute;
            bottom: -8px;
            left: 50%;
            transform: translateX(-50%);
            width: 16px;
            height: 16px;
            background-color: {$config['base_color_top']};
            border-radius: 50%;
            z-index: 15;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
        }

        #{$config['container_id']} .spring-container {
            position: relative;
            width: 30px;
            height: {$config['spring_height']}px;
            margin: 0 auto;
        }

        #{$config['container_id']} .pendulum-assembly:active {
            cursor: grabbing;
        }

        #{$config['container_id']} .spring {
            position: absolute;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
        }

        #{$config['container_id']} .spring-coil {
            width: 100%;
            height: 15px;
            border: 3px solid {$config['spring_color']};
            border-radius: 50%;
            background-color: transparent;
            box-sizing: border-box;
        }

        #{$config['container_id']} .image-container {
            position: relative;
            width: {$config['image_size']}px;
            height: {$config['image_size']}px;
            margin: 0 auto;
            margin-top: -8px; /* 与弹簧顶部连接 */
        }

        #{$config['container_id']} .image-container::before {
            content: '';
            position: absolute;
            bottom: -6px;
            left: 50%;
            transform: translateX(-50%);
            width: 12px;
            height: 12px;
            background-color: {$config['spring_color']};
            border-radius: 50%;
            z-index: 5;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
        }

        #{$config['container_id']} .pendulum-image {
            width: 100%;
            height: 100%;
            border-radius: {$config['image_border_radius']}%;
            object-fit: cover;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            background-color: {$config['image_bg']};
            border: 3px solid {$config['image_border']};
        }

        #{$config['container_id']} .pendulum-assembly:hover {
            animation: gentle-swing-{$config['container_id']} 2s ease-in-out infinite;
        }

        @keyframes gentle-swing-{$config['container_id']} {
            0%, 100% { transform: translateX(-50%) rotate(0deg); }
            25% { transform: translateX(-50%) rotate(5deg); }
            75% { transform: translateX(-50%) rotate(-5deg); }
        }

HTML;

    if ($config['show_config']) {
        $html .= <<<HTML
        #{$config['container_id']} .config-panel {
            position: absolute;
            top: -200px;
            right: 0;
            background: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            z-index: 100;
            width: 200px;
        }

        #{$config['container_id']} .config-panel h3 {
            margin-top: 0;
            margin-bottom: 10px;
            color: #333;
            font-size: 14px;
        }

        #{$config['container_id']} .config-item {
            margin-bottom: 10px;
        }

        #{$config['container_id']} .config-item label {
            display: block;
            margin-bottom: 5px;
            font-size: 12px;
            color: #555;
        }

        #{$config['container_id']} .config-item input {
            width: 100%;
            padding: 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 12px;
        }

        #{$config['container_id']} .config-item button {
            background: #4CAF50;
            color: white;
            border: none;
            padding: 6px 10px;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 5px;
            font-size: 12px;
            width: 100%;
        }

        #{$config['container_id']} .config-item button:hover {
            background: #45a049;
        }
HTML;
    }

    $html .= <<<HTML
    </style>

    <div class="spring-widget">
        <div class="base"></div>

        <div class="pendulum-assembly" id="pendulumAssembly-{$config['container_id']}">
            <div class="spring-connector"></div>
            <div class="spring-container" id="springContainer-{$config['container_id']}">
                <div class="spring" id="spring-{$config['container_id']}">
                    {$coils}
                </div>
            </div>

            <div class="image-container" id="imageContainer-{$config['container_id']}">
                <img class="pendulum-image" id="pendulumImage-{$config['container_id']}" src="{$config['image_url']}" alt="摆动物体">
            </div>
        </div>
    </div>

    {$configPanel}

    <script>
        (function() {
            // 获取DOM元素
            const container = document.getElementById('{$config['container_id']}');
            const pendulumAssembly = document.getElementById('pendulumAssembly-{$config['container_id']}');
            const springContainer = document.getElementById('springContainer-{$config['container_id']}');
            const imageContainer = document.getElementById('imageContainer-{$config['container_id']}');
            const pendulumImage = document.getElementById('pendulumImage-{$config['container_id']}');

            // 配置参数
            let springHeight = {$config['spring_height']};
            let imageWidth = {$config['image_size']};
            let imageHeight = {$config['image_size']};

            // 拖动功能
            let isDragging = false;
            let startX, startY;
            let startAngle = 0;

            // 物理参数
            const damping = {$config['damping']};
            const springConstant = {$config['spring_constant']};
            let angle = 0;
            let angleVelocity = 0;
            let animationId = null;

            pendulumAssembly.addEventListener('mousedown', function(e) { startDrag(e, '{$config['container_id']}'); });
            document.addEventListener('mousemove', function(e) { drag(e, '{$config['container_id']}'); });
            document.addEventListener('mouseup', function() { endDrag('{$config['container_id']}'); });

            // 触摸事件支持
            pendulumAssembly.addEventListener('touchstart', function(e) { startDrag(e, '{$config['container_id']}'); });
            document.addEventListener('touchmove', function(e) { drag(e, '{$config['container_id']}'); });
            document.addEventListener('touchend', function() { endDrag('{$config['container_id']}'); });

            // 鼠标悬停效果
            pendulumAssembly.addEventListener('mouseenter', function() {
                if (!isDragging && Math.abs(angle) < 0.01) {
                    pendulumAssembly.classList.add('hovering');
                }
            });

            pendulumAssembly.addEventListener('mouseleave', function() {
                pendulumAssembly.classList.remove('hovering');
            });

HTML;

    if ($config['show_config']) {
        $html .= <<<HTML
            // 配置面板功能
            window.updateImage = function(containerId) {
                if (containerId !== '{$config['container_id']}') return;
                const input = document.getElementById('imageUrl-{$config['container_id']}');
                pendulumImage.src = input.value;
            }

            window.updateSpringHeight = function(containerId) {
                if (containerId !== '{$config['container_id']}') return;
                const input = document.getElementById('springHeightInput-{$config['container_id']}');
                springHeight = parseInt(input.value);
                springContainer.style.height = springHeight + 'px';
                imageContainer.style.bottom = springHeight + 'px';

                // 重新生成弹簧线圈
                const spring = document.getElementById('spring-{$config['container_id']}');
                spring.innerHTML = '';
                const coilCount = Math.floor(springHeight / 20);
                for (let i = 0; i < coilCount; i++) {
                    const coil = document.createElement('div');
                    coil.className = 'spring-coil';
                    spring.appendChild(coil);
                }
            }

            window.updateImageSize = function(containerId) {
                if (containerId !== '{$config['container_id']}') return;
                const input = document.getElementById('imageSizeInput-{$config['container_id']}');
                imageWidth = parseInt(input.value);
                imageHeight = parseInt(input.value);
                pendulumImage.style.width = imageWidth + 'px';
                pendulumImage.style.height = imageHeight + 'px';
            }
HTML;
    }

    $html .= <<<HTML
        })();
    </script>
</div>
HTML;

    return $html;
}

/**
 * 输出弹簧摆动组件所需的JavaScript函数
 * 这些函数只需要在页面中包含一次
 */
function outputSpringPendulumScripts() {
    static $output = false;
    if ($output) return;
    $output = true;

    echo <<<JS
<script>
function startDrag(e, containerId) {
    const container = document.getElementById(containerId);
    const pendulumAssembly = container.querySelector('.pendulum-assembly');

    if (!container.springWidget) {
        container.springWidget = {
            isDragging: false,
            startX: 0,
            startY: 0,
            angle: 0,
            angleVelocity: 0,
            animationId: null
        };
    }

    const widget = container.springWidget;
    widget.isDragging = true;
    widget.startX = e.type.includes('mouse') ? e.clientX : e.touches[0].clientX;
    widget.startY = e.type.includes('mouse') ? e.clientY : e.touches[0].clientY;

    const rect = pendulumAssembly.getBoundingClientRect();
    const centerX = rect.left + rect.width / 2;
    const centerY = rect.bottom;

      widget.angle = 0;
    widget.angleVelocity = 0;

    if (widget.animationId) {
        cancelAnimationFrame(widget.animationId);
        widget.animationId = null;
    }

    e.preventDefault();
}

function drag(e, containerId) {
    const container = document.getElementById(containerId);
    if (!container.springWidget || !container.springWidget.isDragging) return;

    const widget = container.springWidget;
    const pendulumAssembly = container.querySelector('.pendulum-assembly');

    const clientX = e.type.includes('mouse') ? e.clientX : e.touches[0].clientX;
    const clientY = e.type.includes('mouse') ? e.clientY : e.touches[0].clientY;

    const rect = pendulumAssembly.getBoundingClientRect();
    const centerX = rect.left + rect.width / 2;
    const centerY = rect.bottom;

    // 限制拖动范围
    const maxAngle = 60 * (Math.PI / 180); // 最大角度60度
    widget.angle = Math.atan2(clientX - centerX, centerY - clientY);
    widget.angle = Math.max(-maxAngle, Math.min(maxAngle, widget.angle));

    // 应用旋转
    const rotation = widget.angle * (180 / Math.PI);
    pendulumAssembly.style.transform = `translateX(-50%) rotate(${rotation}deg)`;

    e.preventDefault();
}

function endDrag(containerId) {
    const container = document.getElementById(containerId);
    if (!container.springWidget || !container.springWidget.isDragging) return;

    const widget = container.springWidget;
    widget.isDragging = false;

    // 计算释放时的角速度
    if (Math.abs(widget.angle) > 0.01) {
        animatePendulum(containerId);
    }
}

function animatePendulum(containerId) {
    const container = document.getElementById(containerId);
    if (!container.springWidget) return;

    const widget = container.springWidget;
    const pendulumAssembly = container.querySelector('.pendulum-assembly');

    if (widget.isDragging) return;

    // 物理参数
    const damping = container.dataset.damping || 0.98;
    const springConstant = container.dataset.springConstant || 0.05;

    // 应用物理模拟
    widget.angleVelocity += -springConstant * Math.sin(widget.angle); // 重力作用
    widget.angleVelocity *= damping; // 阻尼
    widget.angle += widget.angleVelocity;

    const rotation = widget.angle * (180 / Math.PI);
    pendulumAssembly.style.transform = `translateX(-50%) rotate(${rotation}deg)`;

    // 继续动画，除非角度和速度都接近零
    if (Math.abs(widget.angle) > 0.01 || Math.abs(widget.angleVelocity) > 0.01) {
        widget.animationId = requestAnimationFrame(() => animatePendulum(containerId));
    } else {
        // 摆动停止，重置位置
        widget.angle = 0;
        widget.angleVelocity = 0;
        pendulumAssembly.style.transform = 'translateX(-50%) rotate(0deg)';
    }
}
</script>
JS;
}
?>
