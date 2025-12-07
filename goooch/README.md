# Goooch 主题 - 安装和使用指南

## 概述

Goooch 是一个现代、响应式的 WordPress 主题，专为 Goooch 产品和服务设计。它基于 Bootstrap 5.3.2，提供了完整的功能和美观的设计。

## 功能特性

### 核心功能
- ✅ 完全响应式设计（移动端、平板、桌面）
- ✅ Bootstrap 5.3.2 集成
- ✅ 自定义导航菜单（支持多级下拉菜单）
- ✅ 侧边栏和小工具区域
- ✅ 自定义徽标支持
- ✅ 社交媒体链接集成
- ✅ 多语言支持（国际化）

### 首页功能
- 🎯 Hero 部分（大标题、CTA 按钮）
- 🎠 产品轮播（Bootstrap Carousel）
- 📋 特性部分（3 列卡片布局）
- 📊 统计数据部分
- 💬 推荐/评价部分
- ❓ FAQ 部分（Bootstrap Accordion）
- 🎬 CTA 号召部分
- 🏢 页脚菜单和社交链接

### 模板文件
- `index.php` - 首页
- `page.php` - 页面模板
- `single.php` - 文章模板
- `archive.php` - 归档/列表模板
- `search.php` - 搜索结果页面
- `404.php` - 404 错误页面
- `header.php` - 页头
- `footer.php` - 页脚
- `sidebar.php` - 侧边栏
- `comments.php` - 评论模板
- `searchform.php` - 搜索表单

### 自定义帖子类型
1. **News（新闻）** - URL 结构：`/news/{slug}`
2. **Support（支持）** - URL 结构：`/support/{slug}`
3. **Product（产品）** - URL 结构：`/{slug}`

### 自定义分类法
- FAQ Category（FAQ 分类）
- User Guard（用户卫士分类）
- News Category（新闻分类）

## 安装

### 方法 1：通过 WordPress 管理界面
1. 打开 WordPress 管理后台
2. 导航至**外观** > **主题**
3. 点击**添加主题**
4. 选择 **上传主题**
5. 上传 `goooch.zip` 文件
6. 点击**现在安装**
7. 激活主题

### 方法 2：通过 FTP
1. 使用 FTP 客户端连接到你的 WordPress 服务器
2. 导航到 `/wp-content/themes/` 目录
3. 上传 `goooch` 文件夹到该目录
4. 在 WordPress 管理后台激活主题

## 配置

### 1. 设置菜单

1. 在 WordPress 管理后台，导航至**外观** > **菜单**
2. 创建一个新菜单（例如"主菜单"）
3. 添加菜单项（页面、文章、自定义链接）
4. 支持多级菜单项（创建子菜单项）
5. 在**菜单设置**中，选中**在主导航菜单中显示**
6. 保存菜单

### 2. 上传自定义徽标

1. 导航至**外观** > **自定义**
2. 点击**网站标识**
3. 上传或选择你的 Logo 图片
4. 设置 Logo 宽度和高度
5. 点击**发布**

### 3. 小工具区域配置

#### 侧边栏小工具区域
1. 导航至**外观** > **小工具**
2. 选择**侧边栏**区域
3. 添加所需的小工具（类别、存档、搜索等）

#### 页脚小工具区域
1. 导航至**外观** > **小工具**
2. 选择**页脚小工具区域**
3. 添加所需的小工具

### 4. 多语言支持

主题包含国际化功能。语言文件位置：

```
goooch/languages/
├── goooch.pot          # 翻译模板
├── zh_CN.po            # 中文翻译
├── zh_CN.mo            # 中文编译版本
├── en_US.po            # 英文翻译
├── en_US.mo            # 英文编译版本
├── ja_JP.po            # 日文翻译
└── ja_JP.mo            # 日文编译版本
```

要更改语言，在 `wp-config.php` 中设置：

```php
define( 'WPLANG', 'zh_CN' );  // 中文
define( 'WPLANG', 'en_US' );  // 英文
define( 'WPLANG', 'ja_JP' );  // 日文
```

## 内容创建

### 创建首页内容

1. **创建产品**
   - 导航至**产品** > **添加新产品**
   - 填写标题和描述
   - 上传产品图片作为特色图片
   - 发布

2. **创建新闻文章**
   - 导航至**新闻** > **添加新闻**
   - 填写标题、内容、摘要
   - 上传特色图片
   - 选择新闻分类
   - 发布

3. **创建支持文章**
   - 导航至**支持** > **添加支持**
   - 填写标题、内容
   - 选择 FAQ 分类或用户卫士分类
   - 发布

## 样式自定义

### 修改颜色方案

编辑 `style.css` 中的 CSS 变量：

```css
:root {
  --primary-color: #667eea;        /* 主颜色 */
  --primary-dark: #5568d3;         /* 深色主色 */
  --secondary-color: #764ba2;      /* 副色 */
  /* 更多颜色变量 */
}
```

### 修改字体

在 `style.css` 中编辑 `body` 选择器的 `font-family`

### 修改间距

编辑 `style.css` 中相关的 `padding` 和 `margin` 值

## 开发信息

### 文件结构

```
goooch/
├── style.css              # 主样式表 + 主题头
├── functions.php          # 主题功能和设置
├── index.php              # 首页模板
├── page.php               # 页面模板
├── single.php             # 单篇文章模板
├── archive.php            # 存档模板
├── search.php             # 搜索结果模板
├── 404.php                # 404 错误页面
├── header.php             # 页头部分
├── footer.php             # 页脚部分
├── sidebar.php            # 侧边栏部分
├── comments.php           # 评论模板
├── searchform.php         # 搜索表单
├── js/
│   └── main.js            # 主题脚本
└── languages/             # 翻译文件
    ├── goooch.pot
    ├── zh_CN.po
    ├── zh_CN.mo
    ├── en_US.po
    ├── en_US.mo
    ├── ja_JP.po
    └── ja_JP.mo
```

### 函数钩子

主题提供以下主要函数：

- `goooch_setup()` - 主题初始化
- `goooch_widgets_init()` - 小工具区域注册
- `goooch_enqueue_scripts()` - 脚本和样式加载
- `goooch_get_custom_logo()` - 获取自定义徽标
- `Goooch_Bootstrap_NavWalker` - Bootstrap 菜单导航器类

### 自定义过滤器

- `excerpt_length` - 修改摘录长度
- `excerpt_more` - 修改"更多"文本
- `nav_menu_submenu_css_class` - 自定义菜单 CSS 类

## 常见问题

### Q: 如何添加更多产品到轮播中？
A: 创建更多产品帖子。主题会自动显示最新的产品。

### Q: 如何自定义 Hero 部分的文本？
A: 编辑 `index.php` 中 Hero 部分的文本，或者使用主题定制器。

### Q: 如何添加更多语言支持？
A: 在 `.pot` 文件的基础上创建新的 `.po` 文件，然后编译为 `.mo` 文件。

### Q: 导航菜单不显示下拉菜单怎么办？
A: 确保你创建了菜单项的子项，并且菜单已分配给"主菜单"位置。

## 性能优化

- Bootstrap 从 CDN 加载，无需本地文件
- 使用 Bootstrap 图标（也从 CDN 加载）
- 脚本延迟加载
- 图片可配置大小

## 浏览器兼容性

- Chrome（最新版本）
- Firefox（最新版本）
- Safari（最新版本）
- Edge（最新版本）
- IE 11（有限支持）

## 技术栈

- HTML5
- CSS3
- JavaScript（Vanilla）
- Bootstrap 5.3.2
- PHP 7.4+
- WordPress 6.0+

## 许可证

GPL v2 或更高版本

## 支持

如有问题或需要支持，请联系开发者或访问官方网站。

## 更新日志

### 版本 1.0.0（2024）
- 初始版本发布
- 完整的首页功能
- 所有基础模板
- 多语言支持
