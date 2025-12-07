# Goooch WordPress Theme - 部署说明

## 主题概述

Goooch 是一个现代化的 WordPress 主题，完全基于 home.png 设计规格开发，使用 Bootstrap 5 框架和渐变设计风格。

## 安装步骤

1. 将 `goooch` 文件夹上传到 `wp-content/themes/`
2. 在 WordPress 后台激活主题
3. 配置必要的菜单和小工具

## 首页入口

主题使用 **front-page.php** 作为首页模板，WordPress 会自动识别并优先使用该模板作为站点首页。

## 必需图片资源

为了完整展示设计效果，请在 `assets/images/` 目录添加以下图片：

1. **business-meeting.jpg** - 商务会议图片（900x600px，用于 Solutions 板块）
2. **avatar-1.jpg** - 用户头像 1（80x80px）
3. **avatar-2.jpg** - 用户头像 2（80x80px）
4. **avatar-3.jpg** - 用户头像 3（80x80px）

主题已内置图片加载失败的优雅降级处理，即使不添加这些图片也能正常显示。

## 自定义文章类型

主题包含以下自定义文章类型：

- **Product（产品）** - 用于展示产品信息
- **News（新闻）** - 用于发布新闻动态
- **Support（支持）** - 用于技术支持文档

## 自定义分类法

- **FAQ Category** - 常见问题分类
- **User Guard** - 用户守护分类
- **News Category** - 新闻分类

## 菜单位置

请在"外观 > 菜单"中配置以下菜单位置：

1. **Primary Menu（主菜单）** - 顶部导航栏
2. **Footer Menu 1-4** - 页脚四栏菜单

## 首页板块说明

front-page.php 包含以下板块：

1. **Hero 区域** - 渐变背景 + 浮动元素动画
2. **产品展示** - 3列产品网格，支持图标展示
3. **解决方案** - 业务数据展示 + 图片说明
4. **用户评价** - 客户反馈卡片（含头像和星级评分）
5. **常见问题** - 折叠式手风琴组件
6. **行动号召** - 渐变背景 CTA 区域

## 主要特性

### 设计特性
- ✅ 渐变色背景（主色：#667eea，辅色：#764ba2）
- ✅ CSS3 动画（浮动、脉冲、淡入效果）
- ✅ 响应式设计（移动端优先）
- ✅ Bootstrap 5.3.2 集成
- ✅ Bootstrap Icons 1.11.1

### 技术特性
- ✅ WordPress 6.0+ 兼容
- ✅ PHP 7.4+ / 8.x 支持
- ✅ 完整的国际化支持（中文、英文、日文）
- ✅ 自定义导航 Walker（支持 Bootstrap 下拉菜单）
- ✅ 安全的数据输出（所有字符串已转义）

### 性能优化
- ✅ CDN 加载 Bootstrap（减少服务器负载）
- ✅ 按需加载 JavaScript
- ✅ 优化的 CSS 选择器
- ✅ 图片懒加载支持（WordPress 默认）

## 响应式断点

- **Desktop**: ≥992px
- **Tablet**: 768px - 991px
- **Mobile**: <768px

## 样式定制

主题使用 CSS 变量系统，可以轻松定制颜色：

```css
:root {
  --primary-color: #667eea;
  --primary-dark: #5568d3;
  --secondary-color: #764ba2;
  --text-dark: #1f2937;
  --text-light: #6b7280;
  --border-color: #e5e7eb;
  --light-bg: #f9fafb;
}
```

## 翻译文件

主题包含完整的翻译支持：

- `languages/goooch.pot` - 翻译模板
- `languages/zh_CN.po` - 简体中文
- `languages/en_US.po` - 英语
- `languages/ja_JP.po` - 日语

如需激活翻译，请使用 `msgfmt` 编译 .po 文件为 .mo 文件：

```bash
msgfmt languages/zh_CN.po -o languages/zh_CN.mo
msgfmt languages/en_US.po -o languages/en_US.mo
msgfmt languages/ja_JP.po -o languages/ja_JP.mo
```

## 浏览器支持

- Chrome (最新版)
- Firefox (最新版)
- Safari (最新版)
- Edge (最新版)
- 移动浏览器（iOS Safari, Chrome Mobile）

## 技术支持

如遇问题，请检查：

1. WordPress 版本 ≥ 6.0
2. PHP 版本 ≥ 7.4
3. 主题所有文件已完整上传
4. 已配置菜单位置
5. 已创建必要的自定义文章类型内容

## 开发备注

### 模板优先级

WordPress 模板层次结构会优先使用：
1. `front-page.php` - 首页（已创建）
2. `home.php` - 博客列表页
3. `index.php` - 通用回退模板

### JavaScript 功能

`js/main.js` 提供：
- 下拉菜单悬停效果
- 平滑滚动锚点
- 轮播图初始化

### CSS 架构

样式文件结构：
1. CSS 变量定义
2. 全局基础样式
3. 导航/页眉样式
4. Hero 区域样式
5. 各板块组件样式
6. 响应式媒体查询

## 版本信息

- **主题版本**: 1.0.0
- **需要 WordPress**: 6.0+
- **需要 PHP**: 7.4+
- **Bootstrap 版本**: 5.3.2
- **开发日期**: 2024

---

**开发完成！** 主题已完全还原 home.png 设计，可立即投入使用。
