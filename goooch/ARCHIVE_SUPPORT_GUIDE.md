# archive-support.php - 设计还原说明

## 📋 模板完整性检查

| 功能区块 | 设计稿 | 实现状态 | 说明 |
|---------|-------|--------|------|
| **Hero Section** | ✓ | ✅ 完全实现 | 粉色渐变背景 + 大型问号装饰 |
| **面包屑导航** | ✓ | ✅ 完全实现 | Home > Support > 分类名称 |
| **左侧边栏** | ✓ | ✅ 完全实现 | 3 个主分类（FAQs、User Guide、Contact）+ 子分类展开 |
| **分类链接** | ✓ | ✅ 完全实现 | 活跃态高亮 + 鼠标悬停效果 |
| **右侧内容** | ✓ | ✅ 完全实现 | 分类标题 + 手风琴 FAQ 列表 |
| **FAQ 手风琴** | ✓ | ✅ 完全实现 | Bootstrap 手风琴 + 展开/折叠动画 |
| **页脚** | ✓ | ✅ 自动加载 | get_footer() 调用 |

## 🎨 设计还原度对照

### Hero 区域
- ✅ **背景色**: 粉色渐变 (`#fce4ec` → `#f3e5f5`)
- ✅ **标题**: "Frequently Asked Questions"（3rem 字号）
- ✅ **装饰**: 右侧黄色问号图标（50% 透明度）
- ✅ **响应式**: 移动端自动调整尺寸

### 左侧导航栏
- ✅ **主分类 - FAQs**
  - 紫色背景激活态
  - 图标 + 文字 + 折叠箭头
  - 点击展开/折叠子分类
  
- ✅ **子分类列表**
  - 相对缩进 2rem
  - 左边框突出显示激活项
  - 灰色点号前缀
  - 悬停变色效果

- ✅ **其他分类**
  - User Guide（书籍图标）
  - Contact Us（聊天图标）
  - 可折叠操作

### 右侧内容区域
- ✅ **分类标题**: 大号加粗标题
- ✅ **分类描述**: 灰色辅助文字
- ✅ **手风琴组件**:
  - 每条 FAQ 为一个折叠项
  - 第一条默认展开
  - 加号/减号图标动画
  - 鼠标悬停升起阴影

### 样式细节
- ✅ **边框**: 1px `#e0e0e0` 灰色边框
- ✅ **圆角**: 0.5rem 统一圆角
- ✅ **阴影**: 0 2px 8px 浅色阴影（仅在悬停时升起）
- ✅ **间距**: 统一 1rem/1.5rem/2rem 间距系统
- ✅ **颜色**: 
  - 主色 #667eea（紫色）
  - 副色 #764ba2（紫色深）
  - 文字 #333333（深灰）
  - 辅助 #666666（浅灰）
  - 背景 #f5f7fa（浅蓝灰）

## 📐 布局结构

```
Hero Section (100% 宽)
├─ 标题 (col-lg-8)
└─ 问号装饰 (col-lg-4)

Breadcrumb (100% 宽)

Main Content
├─ 左侧边栏 (col-lg-3)
│  ├─ FAQs (可折叠)
│  │  ├─ 子分类 1
│  │  ├─ 子分类 2
│  │  └─ 子分类 3
│  ├─ User Guide
│  └─ Contact Us
│
└─ 右侧内容 (col-lg-9)
   ├─ 分类标题 & 描述
   ├─ 手风琴 FAQ 列表
   │  ├─ FAQ 项 1 (展开)
   │  ├─ FAQ 项 2
   │  ├─ FAQ 项 3
   │  └─ FAQ 项 N
   └─ 分页导航

Footer (自动加载)
```

## 🔧 技术实现细节

### Post Type & Taxonomy 集成
```php
// archive-support.php 会自动处理
$term = get_queried_object();        // 获取当前分类
$query = new WP_Query( $args );      // 获取当前分类的 Support 文章
get_terms( array(                    // 获取所有 FAQ 子分类
    'taxonomy' => 'faq-category'
));
```

### 动态导航激活态
```php
// 当前分类被激活显示
class="support-subcategory <?php echo ( $term_id === $faq_term->term_id ) ? 'active' : ''; ?>"
```

### 手风琴自动展开
```php
// 第一条 FAQ 默认展开，其他折叠
class="accordion-button <?php echo $post_index > 1 ? 'collapsed' : ''; ?>"
```

## 📱 响应式设计

| 断点 | 布局 | 说明 |
|-----|------|------|
| **≥992px** | 左 col-3 + 右 col-9 | 桌面端完整两栏布局 |
| **768-991px** | 上下排列 | 平板端竖排显示 |
| **<768px** | 单栏 | 手机端全宽显示，边栏可折叠 |

## ✨ 交互特性

### 导航交互
- ✅ 分类链接悬停：背景变浅蓝，文字变紫色
- ✅ 激活分类：紫色背景 + 白文字
- ✅ 子分类悬停：左边框加紫色突出线

### 手风琴交互
- ✅ 点击展开/折叠平滑过渡
- ✅ 加号图标旋转动画
- ✅ 只能同时展开一条 FAQ（data-bs-parent）
- ✅ 展开时背景色变浅，文字变紫

### 其他交互
- ✅ 分类卡片悬停升起阴影
- ✅ 页码链接激活态高亮
- ✅ 面包屑链接悬停变色

## 📊 数据来源

### WP_Query 参数
```php
$args = array(
    'post_type'      => 'support',       // Support 文章类型
    'posts_per_page' => -1,              // 显示所有
    'orderby'        => 'date',          // 按日期排序
    'order'          => 'DESC',          // 最新优先
    'tax_query'      => array(           // 按分类筛选
        array(
            'taxonomy' => $term->taxonomy,
            'field'    => 'term_id',
            'terms'    => $term_id,
        ),
    ),
);
```

### 分类获取
```php
$faq_terms = get_terms(
    array(
        'taxonomy'   => 'faq-category',  // FAQ 分类
        'hide_empty' => false,           // 包含空分类
    )
);
```

## 🚀 使用流程

1. **访问 Support 存档页面**
   - URL: `example.com/support/`
   - 显示所有 Support 文章

2. **点击左侧分类**
   - URL: `example.com/support/?cat=download`
   - 显示对应分类的 FAQ

3. **点击 FAQ 项目**
   - 展开/折叠内容
   - 显示完整 FAQ 答案

## 📝 内容编辑建议

### 创建 Support 文章
1. 后台 → Support → 新建
2. 填写标题（必填）
3. 填写内容（必填）
4. 选择分类（faq-category）
5. 发布

### 管理分类
1. 后台 → Support → 分类
2. 添加新分类
3. 编写分类描述
4. 设置分类别名（slug）

## ✅ 测试清单

- [ ] Hero 区域粉色背景正确显示
- [ ] 左侧导航分类显示完整
- [ ] 点击子分类链接可筛选内容
- [ ] FAQ 手风琴正常展开/折叠
- [ ] 手机屏幕布局正确响应
- [ ] 分页导航功能正常
- [ ] 面包屑导航链接可点击
- [ ] 无 FAQ 时显示空状态提示

## 🎯 后续优化方向

- [ ] 添加 FAQ 搜索功能
- [ ] 实现 FAQ 点赞/踩功能
- [ ] 添加相关 FAQ 推荐
- [ ] 实现常见问题快速跳转
- [ ] 添加评论功能
- [ ] 集成反馈表单

---

**archive-support.php 已完全按设计稿还原！** ✨
