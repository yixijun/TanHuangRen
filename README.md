# 弹簧摆动效果组件

一个交互式的弹簧摆动效果组件，可以轻松集成到任何网页或PHP应用中。

## 功能特点

- 🎨 **高度可定制**: 支持自定义颜色、大小、物理参数等
- 🖱️ **交互丰富**: 支持鼠标拖拽、触摸操作、悬停动画
- 🎯 **物理模拟**: 真实的重力和阻尼效果，自然的摆动动画
- 📱 **响应式设计**: 完美适配各种屏幕尺寸
- 🔧 **易于集成**: 支持多种集成方式，简单易用

## 演示效果

- 🏠 **固定底座**: 页面底部有一个固定底座，作为支撑点
- 🌀 **弹簧连接**: 底座上方连接可配置的弹簧，由多个线圈组成
- 🖼️ **自定义图片**: 弹簧顶部可挂载自定义图片
- 🔄 **悬停动画**: 鼠标悬停时图片和弹簧会轻微摆动
- 🖱️ **拖拽交互**: 支持鼠标和触摸拖拽，底座保持不动
- 🎪 **物理效果**: 松开鼠标后图片会按照物理规律自然摆动并逐渐停止

## 文件说明

### 1. spring-pendulum.html
完整的独立HTML文件，包含所有功能，可以直接在浏览器中打开查看效果。

### 2. spring-widget.php
PHP版本，支持通过URL参数配置：
```
spring-widget.php?image=path/to/image.jpg&spring_height=250&image_size=100&spring_color=#3498db
```

### 3. spring-include.php (推荐)
可被其他PHP文件引用的组件库，支持在同一页面中使用多个独立的弹簧摆动组件。

### 4. example.php
使用示例和说明文档，展示各种配置选项的效果。

### 5. README.md
本文档，详细说明如何使用和配置组件。

## 快速开始

### 方法1: 直接使用HTML文件
```bash
# 直接在浏览器中打开
open spring-pendulum.html
```

### 方法2: PHP URL参数方式
```php
<?php
include 'spring-widget.php';
?>
```
然后通过URL访问：
```
http://yourdomain.com/spring-widget.php?image=custom.jpg&spring_height=250
```

### 方法3: 组件引用方式（推荐）
```php
<?php
// 1. 包含组件库
require_once 'spring-include.php';

// 2. 在页面头部输出必要的JavaScript函数
outputSpringPendulumScripts();

// 3. 渲染组件
echo renderSpringPendulum([
    'image_url' => 'path/to/your/image.jpg',
    'spring_height' => 200,
    'image_size' => 80,
    'spring_color' => '#3498db'
]);
?>
```

## 配置参数

### 基本参数

| 参数 | 类型 | 默认值 | 说明 |
|------|------|--------|------|
| `image_url` | string | `https://picsum.photos/seed/pendulum/80/80.jpg` | 图片URL地址 |
| `spring_height` | number | `200` | 弹簧高度（像素） |
| `image_size` | number | `80` | 图片大小（像素） |

### 颜色配置

| 参数 | 类型 | 默认值 | 说明 |
|------|------|--------|------|
| `bg_color` | string | `#f0f0f0` | 背景颜色 |
| `base_color_top` | string | `#4a4a4a` | 底座顶部颜色 |
| `base_color_bottom` | string | `#2c2c2c` | 底座底部颜色 |
| `spring_color` | string | `#555` | 弹簧颜色 |
| `image_bg` | string | `#fff` | 图片背景颜色 |
| `image_border` | string | `#ddd` | 图片边框颜色 |

### 样式配置

| 参数 | 类型 | 默认值 | 说明 |
|------|------|--------|------|
| `image_border_radius` | string | `50` | 图片圆角（百分比） |
| `container_id` | string | 自动生成 | 容器ID（用于多个组件） |

### 物理参数

| 参数 | 类型 | 默认值 | 说明 |
|------|------|--------|------|
| `damping` | number | `0.98` | 阻尼系数（0-1），值越小阻尼越大 |
| `spring_constant` | number | `0.05` | 弹簧常数，值越大摆动越快 |
| `max_angle` | number | `60` | 最大摆动角度（度） |

### 界面配置

| 参数 | 类型 | 默认值 | 说明 |
|------|------|--------|------|
| `show_config` | boolean | `false` | 是否显示配置面板 |

## 使用示例

### 示例1: 基本使用
```php
<?php
require_once 'spring-include.php';
outputSpringPendulumScripts();

echo renderSpringPendulum([
    'image_url' => 'https://example.com/my-image.jpg',
    'spring_height' => 250,
    'image_size' => 100
]);
?>
```

### 示例2: 自定义颜色主题
```php
<?php
echo renderSpringPendulum([
    'image_url' => 'logo.png',
    'spring_height' => 180,
    'image_size' => 60,
    'spring_color' => '#3498db',
    'base_color_top' => '#2980b9',
    'base_color_bottom' => '#1a5276',
    'image_border' => '#2980b9'
]);
?>
```

### 示例3: 调整物理效果
```php
<?php
echo renderSpringPendulum([
    'image_url' => 'pendulum.png',
    'spring_height' => 300,
    'damping' => 0.95,      // 更大的阻尼，更快停止
    'spring_constant' => 0.08, // 更大的弹簧常数，更快摆动
    'max_angle' => 45        // 限制最大摆动角度
]);
?>
```

### 示例4: 多个组件在同一页面
```php
<?php
require_once 'spring-include.php';
outputSpringPendulumScripts();
?>

<div class="container">
    <h2>产品展示</h2>

    <div class="product-row">
        <?php
        echo renderSpringPendulum([
            'image_url' => 'product1.jpg',
            'spring_color' => '#e74c3c',
            'container_id' => 'product-1'
        ]);

        echo renderSpringPendulum([
            'image_url' => 'product2.jpg',
            'spring_color' => '#2ecc71',
            'container_id' => 'product-2'
        ]);

        echo renderSpringPendulum([
            'image_url' => 'product3.jpg',
            'spring_color' => '#3498db',
            'container_id' => 'product-3'
        ]);
        ?>
    </div>
</div>
```

## 技术实现

### 核心原理

1. **DOM结构**: 使用三个主要元素 - 底座(base)、弹簧容器(spring-container)和图片(image-container)
2. **CSS动画**: 使用CSS transform实现旋转和位移
3. **JavaScript物理引擎**: 实现基于物理公式的摆动效果
4. **事件处理**: 处理鼠标/触摸事件，实现拖拽交互

### 物理模拟

组件使用简化的物理模型模拟单摆运动：

```
角加速度 = -g/L * sin(角度)
角速度 += 角加速度 * dt
角速度 *= 阻尼系数
角度 += 角速度 * dt
```

其中：
- g: 重力加速度
- L: 摆长（弹簧高度）
- 阻尼系数: 模拟空气阻力

### 响应式设计

- 使用相对单位和flexbox布局
- 支持触摸设备
- 自动适应不同屏幕尺寸

## 浏览器兼容性

- ✅ Chrome 60+
- ✅ Firefox 55+
- ✅ Safari 12+
- ✅ Edge 79+
- ⚠️ IE 11 (部分功能)

## 自定义开发

### 扩展样式

可以通过CSS覆盖默认样式：

```css
/* 自定义底座样式 */
.spring-widget-container .base {
    background: linear-gradient(to bottom, #ff6b6b, #ee5a24);
    width: 250px;
    height: 50px;
}

/* 自定义图片样式 */
.spring-widget-container .pendulum-image {
    border-radius: 20%;
    border-width: 5px;
}
```

### 添加新功能

可以通过修改 `renderSpringPendulum()` 函数添加新功能：

```php
function renderSpringPendulum($config = []) {
    // 添加新的配置参数
    $defaultConfig = [
        // ... 现有参数
        'new_feature' => 'default_value',
    ];

    // 在HTML中添加新元素
    $html .= '<div class="new-element">' . $config['new_feature'] . '</div>';

    // 添加新的JavaScript功能
    $html .= '<script> // 新的JS代码 </script>';

    return $html;
}
```

## 常见问题

### Q: 如何在同一个页面使用多个弹簧摆动组件？
A: 使用 `spring-include.php` 方式，每个组件会有独立的容器ID和状态管理。

### Q: 如何改变图片的形状？
A: 通过设置 `image_border_radius` 参数，`0`为方形，`50`为圆形。

### Q: 如何让摆动更快/更慢停止？
A: 调整 `damping` 参数，值越小停止越快。

### Q: 如何限制摆动角度？
A: 设置 `max_angle` 参数来限制最大摆动角度。

### Q: 是否支持SVG图片？
A: 是的，只要能在 `<img>` 标签中显示的图片格式都支持。

### Q: 如何在移动设备上优化体验？
A: 组件已内置触摸支持，无需额外配置。

## 版本历史

### v1.0.0 (2024-01-01)
- 初始版本发布
- 支持基本的弹簧摆动效果
- 实现拖拽和物理模拟

### v1.1.0 (2024-01-15)
- 修复图片和弹簧同步摆动问题
- 优化物理模拟效果
- 改进代码结构，支持多实例

## 许可证

MIT License - 详见 LICENSE 文件

## 贡献

欢迎提交 Issue 和 Pull Request！

---

**作者**: [您的姓名]
**联系**: [your-email@example.com]
**项目地址**: [https://github.com/your-username/spring-pendulum]