<?php
/**
 * 弹簧摆动小部件
 * 可以通过设置参数来自定义外观和行为
 */

// 配置参数（可以通过GET或POST参数覆盖）
$imageUrl = $_GET['image'] ?? $_POST['image'] ?? 'https://picsum.photos/seed/pendulum/80/80.jpg';
$springHeight = $_GET['spring_height'] ?? $_POST['spring_height'] ?? 200;
$imageSize = $_GET['image_size'] ?? $_POST['image_size'] ?? 80;
$showConfig = $_GET['config'] ?? $_POST['config'] ?? false;

// 将布尔值字符串转换为真正的布尔值
$showConfig = filter_var($showConfig, FILTER_VALIDATE_BOOLEAN);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>弹簧摆动小部件</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            height: 100vh;
            background-color: <?php echo $_GET['bg_color'] ?? '#f0f0f0'; ?>;
            overflow: hidden;
            font-family: Arial, sans-serif;
        }

        .container {
            position: relative;
            width: 100%;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
        }

        .base {
            position: relative;
            width: 200px;
            height: 40px;
            background: linear-gradient(to bottom, <?php echo $_GET['base_color_top'] ?? '#4a4a4a'; ?>, <?php echo $_GET['base_color_bottom'] ?? '#2c2c2c'; ?>);
            margin: 0 auto;
            border-radius: 5px 5px 0 0;
            box-shadow: 0 -5px 15px rgba(0, 0, 0, 0.3);
            z-index: 10;
        }

        .spring-container {
            position: absolute;
            bottom: 40px;
            left: 50%;
            transform: translateX(-50%);
            width: 30px;
            height: <?php echo $springHeight; ?>px;
            transform-origin: bottom center;
            transition: none;
        }

        .spring {
            position: absolute;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
        }

        .spring-coil {
            width: 100%;
            height: 15px;
            border: 3px solid <?php echo $_GET['spring_color'] ?? '#555'; ?>;
            border-radius: 50%;
            background-color: transparent;
        }

        .image-container {
            position: absolute;
            bottom: <?php echo $springHeight; ?>px;
            left: 50%;
            transform: translateX(-50%);
            transform-origin: center bottom;
            cursor: grab;
            user-select: none;
            transition: none;
        }

        .image-container:active {
            cursor: grabbing;
        }

        .pendulum-image {
            width: <?php echo $imageSize; ?>px;
            height: <?php echo $imageSize; ?>px;
            border-radius: <?php echo $_GET['image_border_radius'] ?? '50'; ?>%;
            object-fit: cover;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            background-color: <?php echo $_GET['image_bg'] ?? '#fff'; ?>;
            border: 3px solid <?php echo $_GET['image_border'] ?? '#ddd'; ?>;
        }

        /* 悬停动画 */
        @keyframes gentle-swing {
            0%, 100% { transform: translateX(-50%) rotate(0deg); }
            25% { transform: translateX(-50%) rotate(5deg); }
            75% { transform: translateX(-50%) rotate(-5deg); }
        }

        .image-container:hover {
            animation: gentle-swing 2s ease-in-out infinite;
        }

        .spring-container.hovering {
            animation: spring-stretch 2s ease-in-out infinite;
        }

        @keyframes spring-stretch {
            0%, 100% { height: <?php echo $springHeight; ?>px; }
            50% { height: <?php echo ($springHeight * 0.9); ?>px; }
        }

        <?php if ($showConfig): ?>
        /* 配置面板 */
        .config-panel {
            position: fixed;
            top: 20px;
            right: 20px;
            background: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            z-index: 100;
        }

        .config-panel h3 {
            margin-top: 0;
            margin-bottom: 10px;
            color: #333;
        }

        .config-item {
            margin-bottom: 10px;
        }

        .config-item label {
            display: block;
            margin-bottom: 5px;
            font-size: 14px;
            color: #555;
        }

        .config-item input {
            width: 100%;
            padding: 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .config-item button {
            background: #4CAF50;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 5px;
        }

        .config-item button:hover {
            background: #45a049;
        }
        <?php endif; ?>
    </style>
</head>
<body>
    <div class="container">
        <div class="spring-container" id="springContainer">
            <div class="spring" id="spring">
                <?php
                // 动态生成弹簧线圈
                $coilCount = floor($springHeight / 20);
                for ($i = 0; $i < $coilCount; $i++) {
                    echo '<div class="spring-coil"></div>';
                }
                ?>
            </div>
        </div>

        <div class="image-container" id="imageContainer">
            <img class="pendulum-image" id="pendulumImage" src="<?php echo htmlspecialchars($imageUrl); ?>" alt="摆动物体">
        </div>

        <div class="base"></div>
    </div>

    <?php if ($showConfig): ?>
    <!-- 配置面板 -->
    <div class="config-panel">
        <h3>配置参数</h3>
        <div class="config-item">
            <label for="imageUrl">图片URL:</label>
            <input type="text" id="imageUrl" value="<?php echo htmlspecialchars($imageUrl); ?>">
            <button onclick="updateImage()">更新图片</button>
        </div>
        <div class="config-item">
            <label for="springHeightInput">弹簧高度 (px):</label>
            <input type="number" id="springHeightInput" value="<?php echo $springHeight; ?>" min="100" max="400">
            <button onclick="updateSpringHeight()">更新高度</button>
        </div>
        <div class="config-item">
            <label for="imageSizeInput">图片大小 (px):</label>
            <input type="number" id="imageSizeInput" value="<?php echo $imageSize; ?>" min="40" max="150">
            <button onclick="updateImageSize()">更新大小</button>
        </div>
    </div>
    <?php endif; ?>

    <script>
        // 获取DOM元素
        const springContainer = document.getElementById('springContainer');
        const imageContainer = document.getElementById('imageContainer');
        const pendulumImage = document.getElementById('pendulumImage');

        // 配置参数
        let springHeight = <?php echo $springHeight; ?>;
        let imageWidth = <?php echo $imageSize; ?>;
        let imageHeight = <?php echo $imageSize; ?>;

        // 拖动功能
        let isDragging = false;
        let startX, startY;
        let startAngle = 0;

        // 物理参数
        const damping = <?php echo $_GET['damping'] ?? 0.985; ?>; // 阻尼系数，更接近1表示阻尼更小
        const springConstant = <?php echo $_GET['spring_constant'] ?? 0.02; ?>; // 弹簧常数，更小表示摆动更慢
        let angle = 0;
        let angleVelocity = 0;
        let animationId = null;

        imageContainer.addEventListener('mousedown', startDrag);
        document.addEventListener('mousemove', drag);
        document.addEventListener('mouseup', endDrag);

        // 触摸事件支持
        imageContainer.addEventListener('touchstart', startDrag);
        document.addEventListener('touchmove', drag);
        document.addEventListener('touchend', endDrag);

        function startDrag(e) {
            isDragging = true;
            startX = e.type.includes('mouse') ? e.clientX : e.touches[0].clientX;
            startY = e.type.includes('mouse') ? e.clientY : e.touches[0].clientY;

            const rect = imageContainer.getBoundingClientRect();
            const centerX = rect.left + rect.width / 2;
            const centerY = rect.bottom;

            startAngle = Math.atan2(startX - centerX, centerY - startY);
            angleVelocity = 0;

            if (animationId) {
                cancelAnimationFrame(animationId);
                animationId = null;
            }

            e.preventDefault();
        }

        function drag(e) {
            if (!isDragging) return;

            const clientX = e.type.includes('mouse') ? e.clientX : e.touches[0].clientX;
            const clientY = e.type.includes('mouse') ? e.clientY : e.touches[0].clientY;

            const rect = imageContainer.getBoundingClientRect();
            const centerX = rect.left + rect.width / 2;
            const centerY = rect.bottom;

            // 限制拖动范围
            const maxAngle = <?php echo ($_GET['max_angle'] ?? 60) * (M_PI / 180); ?>; // 最大角度
            angle = Math.atan2(clientX - centerX, centerY - clientY);
            angle = Math.max(-maxAngle, Math.min(maxAngle, angle));

            // 应用旋转
            const rotation = angle * (180 / Math.PI);
            springContainer.style.transform = `translateX(-50%) rotate(${rotation}deg)`;
            imageContainer.style.transform = `translateX(-50%) rotate(${rotation}deg)`;

            e.preventDefault();
        }

        function endDrag() {
            if (!isDragging) return;
            isDragging = false;

            // 计算释放时的角速度
            if (Math.abs(angle) > 0.01) {
                animatePendulum();
            }
        }

        function animatePendulum() {
            if (isDragging) return;

            // 应用物理模拟
            angleVelocity += -springConstant * Math.sin(angle); // 重力作用
            angleVelocity *= damping; // 阻尼
            angle += angleVelocity;

            const rotation = angle * (180 / Math.PI);
            springContainer.style.transform = `translateX(-50%) rotate(${rotation}deg)`;
            imageContainer.style.transform = `translateX(-50%) rotate(${rotation}deg)`;

            // 继续动画，除非角度和速度都接近零
            if (Math.abs(angle) > 0.01 || Math.abs(angleVelocity) > 0.01) {
                animationId = requestAnimationFrame(animatePendulum);
            } else {
                // 摆动停止，重置位置
                angle = 0;
                angleVelocity = 0;
                springContainer.style.transform = 'translateX(-50%) rotate(0deg)';
                imageContainer.style.transform = 'translateX(-50%) rotate(0deg)';
            }
        }

        // 鼠标悬停效果
        imageContainer.addEventListener('mouseenter', function() {
            if (!isDragging && Math.abs(angle) < 0.01) {
                springContainer.classList.add('hovering');
            }
        });

        imageContainer.addEventListener('mouseleave', function() {
            springContainer.classList.remove('hovering');
        });

        <?php if ($showConfig): ?>
        // 配置面板功能
        function updateImage() {
            const input = document.getElementById('imageUrl');
            pendulumImage.src = input.value;
        }

        function updateSpringHeight() {
            const input = document.getElementById('springHeightInput');
            springHeight = parseInt(input.value);
            springContainer.style.height = springHeight + 'px';
            imageContainer.style.bottom = springHeight + 'px';

            // 重新生成弹簧线圈
            const spring = document.getElementById('spring');
            spring.innerHTML = '';
            const coilCount = Math.floor(springHeight / 20);
            for (let i = 0; i < coilCount; i++) {
                const coil = document.createElement('div');
                coil.className = 'spring-coil';
                spring.appendChild(coil);
            }
        }

        function updateImageSize() {
            const input = document.getElementById('imageSizeInput');
            imageWidth = parseInt(input.value);
            imageHeight = parseInt(input.value);
            pendulumImage.style.width = imageWidth + 'px';
            pendulumImage.style.height = imageHeight + 'px';
        }
        <?php endif; ?>
    </script>
</body>
</html>