# theme.json 激活指南

## 概述

Goooch 主题现已完全支持 WordPress 6.0+ 的 `theme.json` 配置系统。该系统为块编辑器提供统一的设计系统，包括颜色、排版、间距等。

## 自动激活说明

### WordPress 6.0+ 自动识别

在 WordPress 6.0 及以上版本中，`theme.json` 会**自动加载**，无需任何额外配置。系统会自动执行以下操作：

1. ✅ 读取 `theme.json` 文件
2. ✅ 注册颜色调色板
3. ✅ 注册字体大小配置
4. ✅ 应用块样式规则
5. ✅ 在块编辑器中显示配置的选项

### 主题已配置的支持

已在 `functions.php` 中添加以下支持：

```php
// 启用块编辑器功能
add_theme_support( 'wp-block-styles' );

// 启用响应式嵌入
add_theme_support( 'responsive-embeds' );

// 启用自定义块间距 (WordPress 6.1+)
add_theme_support( 'block-spacing' );

// 启用链接颜色选择器 (WordPress 6.2+)
add_theme_support( 'experimental-link-color' );
```

## theme.json 配置内容

### 1. 颜色系统

预设 12 种调色板颜色：
- **Primary（主色）**: #667eea
- **Secondary（副色）**: #764ba2
- **Success/Info/Warning/Danger** - 状态颜色
- **Text/Border** - 通用颜色

编辑者只能从预设颜色中选择，保证设计一致性。

### 2. 排版系统

- **8 个标准字号**（从 0.875rem 到 3.5rem）
- **3 个字体族**（系统字体、衬线体、等宽字体）
- **行高、字重** 自动管理

### 3. 间距系统

- **10 个预设间距值**（从 0.25rem 到 5rem）
- 用于 `margin` 和 `padding` 控制

### 4. 区块样式预设

优化了以下块的样式：
- **按钮** - 圆形边角、渐变背景、悬停效果
- **标题** - 层级化字号
- **段落** - 自定义行高和颜色
- **代码块** - 浅色背景和等宽字体
- **引用块** - 左边框强调
- **分隔符** - 自定义颜色和间距

## 在块编辑器中的表现

### 编辑器中可见的效果

1. **颜色选择器**只显示 12 个预设颜色（不允许自定义）
2. **字号选择** - 8 个预设字号可选
3. **块样式** - 点击块后，侧栏显示样式选项
4. **排版控制** - 每个块都可以调整预设的排版属性

### 编辑器样式文件

`css/editor-style.css` 提供：
- Bootstrap 集成
- 编辑器内的正确样式预览
- 与前端一致的外观

## 验证激活状态

### 检查方法 1：WordPress 后台

1. 进入 WordPress 后台
2. 编辑任意文章或页面
3. 进入块编辑器
4. 添加任意块（如段落、按钮）
5. 在块的设置中查看颜色选择器 - 应该只显示 12 个预设颜色

### 检查方法 2：开发者工具

查看 WordPress 前端，检查是否应用了 `theme.json` 中的样式：

```bash
# 在主题目录运行
ls -la theme.json
cat theme.json | head -20
```

### 检查方法 3：WordPress 调试

在 WordPress 后台编辑页面时，打开浏览器开发工具（F12）的 Console，输入：

```javascript
// 检查是否加载了 theme.json
if (wp.data) {
  console.log(wp.data.select('core/blocks').getBlockTypes());
}
```

## 文件结构

```
goooch/
├── theme.json              ← 设计系统配置
├── css/
│   └── editor-style.css    ← 编辑器样式
├── functions.php           ← 已配置必要的 add_theme_support()
└── style.css               ← 前端样式
```

## 版本兼容性

| WordPress 版本 | 状态 | 说明 |
|---|---|---|
| 6.5+ | ✅ 完全支持 | 所有功能正常 |
| 6.2-6.4 | ✅ 完全支持 | 部分新功能可用 |
| 6.0-6.1 | ✅ 支持 | 基础功能可用 |
| < 6.0 | ❌ 不支持 | 需要升级 WordPress |

## 故障排除

### 颜色没有在块编辑器中显示

**解决方案**：
1. 清除浏览器缓存
2. 重新激活主题
3. 检查 `theme.json` 文件是否存在且有效

### 样式未应用

**解决方案**：
1. 确认 WordPress 版本 ≥ 6.0
2. 检查 `editor-style.css` 是否被正确加载
3. 在 `functions.php` 中验证 `add_editor_style()` 调用

### 块编辑器加载缓慢

**解决方案**：
1. 检查浏览器网络（Bootstrap CDN）是否可访问
2. 清除 WordPress 缓存插件
3. 检查服务器 PHP 版本

## 下一步

### 进一步定制

可以修改 `theme.json` 以：
- 添加/移除调色板颜色
- 调整字体大小范围
- 修改块的默认样式
- 添加自定义字体

### 创建块模式

使用 `theme.json` 中的 `templateParts` 创建可复用的块模式：

```json
"patterns": [
  {
    "name": "custom-hero",
    "title": "Custom Hero Section",
    "description": "A hero section with gradient background"
  }
]
```

## 总结

✅ **theme.json 已完全配置并将在 WordPress 6.0+ 中自动激活**

主题现在提供：
- 统一的设计系统
- 块编辑器完全支持
- 编辑器和前端样式一致性
- 防止设计混乱的颜色/排版限制
