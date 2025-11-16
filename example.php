<?php
// 包含弹簧摆动组件
require_once 'spring-include.php';

// 在页面头部输出必要的JavaScript函数
outputSpringPendulumScripts();
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>弹簧摆动效果示例</title>
    <style>
        body {
            margin: 0;
            padding: 20px;
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
        }
        .examples {
            display: flex;
            flex-wrap: wrap;
            gap: 40px;
            justify-content: center;
            align-items: flex-end;
            height: 80vh;
        }
        .example-item {
            text-align: center;
        }
        .example-item h3 {
            margin-top: 0;
            color: #333;
        }
    </style>
</head>
<body>
    <h1 style="text-align: center; color: #333;">弹簧摆动效果示例</h1>

    <div class="examples">
        <div class="example-item">
            <h3>默认配置</h3>
            <?php
            echo renderSpringPendulum([
                'image_url' => 'https://picsum.photos/seed/example1/80/80.jpg',
                'spring_height' => 200,
                'image_size' => 80
            ]);
            ?>
        </div>

        <div class="example-item">
            <h3>蓝色主题</h3>
            <?php
            echo renderSpringPendulum([
                'image_url' => 'https://picsum.photos/seed/example2/60/60.jpg',
                'spring_height' => 250,
                'image_size' => 60,
                'spring_color' => '#3498db',
                'base_color_top' => '#2980b9',
                'base_color_bottom' => '#1a5276'
            ]);
            ?>
        </div>

        <div class="example-item">
            <h3>红色主题</h3>
            <?php
            echo renderSpringPendulum([
                'image_url' => 'https://picsum.photos/seed/example3/100/100.jpg',
                'spring_height' => 180,
                'image_size' => 100,
                'spring_color' => '#e74c3c',
                'base_color_top' => '#c0392b',
                'base_color_bottom' => '#922b21',
                'image_border_radius' => '20',
                'image_border' => '#c0392b'
            ]);
            ?>
        </div>
    </div>

    <div style="text-align: center; margin-top: 20px;">
        <h3>带配置面板的示例</h3>
        <?php
        echo renderSpringPendulum([
            'image_url' => 'https://picsum.photos/seed/configurable/80/80.jpg',
            'spring_height' => 220,
            'image_size' => 80,
            'show_config' => true,
            'spring_color' => '#16a085',
            'base_color_top' => '#138d75',
            'base_color_bottom' => '#0e6655'
        ]);
        ?>
    </div>

    <div style="margin-top: 40px; padding: 20px; background-color: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <h2>使用说明</h2>
        <p>要使用此组件，请按照以下步骤：</p>
        <ol>
            <li>包含 <code>spring-include.php</code> 文件</li>
            <li>在页面头部调用 <code>outputSpringPendulumScripts()</code></li>
            <li>使用 <code>renderSpringPendulum($config)</code> 函数渲染组件</li>
        </ol>

        <h3>配置参数</h3>
        <ul>
            <li><strong>image_url</strong>: 图片URL地址</li>
            <li><strong>spring_height</strong>: 弹簧高度（像素）</li>
            <li><strong>image_size</strong>: 图片大小（像素）</li>
            <li><strong>spring_color</strong>: 弹簧颜色</li>
            <li><strong>base_color_top</strong>: 底座顶部颜色</li>
            <li><strong>base_color_bottom</strong>: 底座底部颜色</li>
            <li><strong>image_border_radius</strong>: 图片圆角（百分比）</li>
            <li><strong>image_border</strong>: 图片边框颜色</li>
            <li><strong>damping</strong>: 阻尼系数（0-1）</li>
            <li><strong>spring_constant</strong>: 弹簧常数</li>
            <li><strong>max_angle</strong>: 最大摆动角度（度）</li>
            <li><strong>show_config</strong>: 是否显示配置面板（布尔值）</li>
        </ul>

        <h3>使用示例</h3>
        <pre><code>&lt;?php
require_once 'spring-include.php';
outputSpringPendulumScripts();
?&gt;

&lt;html&gt;
&lt;body&gt;
    &lt;?php
    echo renderSpringPendulum([
        'image_url' => 'path/to/your/image.jpg',
        'spring_height' => 200,
        'image_size' => 80,
        'spring_color' => '#3498db'
    ]);
    ?&gt;
&lt;/body&gt;
&lt;/html&gt;</code></pre>
    </div>
</body>
</html>